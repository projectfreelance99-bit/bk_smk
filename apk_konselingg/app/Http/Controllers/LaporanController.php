<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Pelanggaran;
use App\Support\SimplePdfExporter;
use App\Support\SimpleXlsxExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);

        if (Auth::user()->role === 'admin') {
            return view('admin.laporan.index', [
                'konseling' => $report['konseling'],
                'pelanggaran' => $report['pelanggaran'],
            ]);
        }

        if (Auth::user()->role === 'guru_bk') {
            return view('guru_bk.laporan.index', [
                ...$report,
                'filters' => $filters,
                'kelasList' => Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get(),
                'periodLabel' => $this->periodLabel($filters),
            ]);
        }

        abort(403);
    }

    public function exportExcel(Request $request)
    {
        abort_unless(Auth::user()->role === 'guru_bk', 403);

        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);
        $path = SimpleXlsxExporter::create(
            $this->exportHeaders(),
            $this->exportRows($report['rows']),
            [
                'LAPORAN BIMBINGAN DAN KONSELING',
                'Periode: '.$this->periodLabel($filters),
                'Guru BK: '.(Auth::user()->nama ?? Auth::user()->username),
                'Jumlah data: '.$report['rows']->count(),
            ]
        );

        return response()->download(
            $path,
            'laporan-bk-'.now()->format('Ymd-His').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function exportPdf(Request $request)
    {
        abort_unless(Auth::user()->role === 'guru_bk', 403);

        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);
        $pdf = SimplePdfExporter::create(
            'LAPORAN BIMBINGAN DAN KONSELING',
            'Periode: '.$this->periodLabel($filters).' | Guru BK: '.(Auth::user()->nama ?? Auth::user()->username),
            ['No', 'Jenis', 'Tanggal', 'Siswa', 'Kelas', 'Jenis Pelanggaran', 'Poin', 'Status'],
            $this->pdfRows($report['rows'])
        );

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-bk-'.now()->format('Ymd-His').'.pdf"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }

    public function kelas(Request $request)
    {
        $filters = $this->validatedWaliFilters($request);
        $kelasList = $this->kelasWali();
        $report = $this->buildReport($filters, $kelasList->pluck('id_kelas')->all());

        return view('walikelas.laporan.index', [
            ...$report,
            'filters' => $filters,
            'kelasList' => $kelasList,
            'periodLabel' => $this->periodLabel($filters),
        ]);
    }

    public function exportKelasExcel(Request $request)
    {
        $filters = $this->validatedWaliFilters($request);
        $report = $this->buildReport($filters, $this->kelasWali()->pluck('id_kelas')->all());
        $path = SimpleXlsxExporter::create(
            $this->exportHeaders(),
            $this->exportRows($report['rows']),
            [
                'LAPORAN WALI KELAS',
                'Periode: '.$this->periodLabel($filters),
                'Wali Kelas: '.(Auth::user()->nama ?? Auth::user()->username),
                'Jumlah data: '.$report['rows']->count(),
            ]
        );

        return response()->download(
            $path,
            'laporan-wali-kelas-'.now()->format('Ymd-His').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function exportKelasPdf(Request $request)
    {
        $filters = $this->validatedWaliFilters($request);
        $report = $this->buildReport($filters, $this->kelasWali()->pluck('id_kelas')->all());
        $pdf = SimplePdfExporter::create(
            'LAPORAN WALI KELAS',
            'Periode: '.$this->periodLabel($filters).' | Wali Kelas: '.(Auth::user()->nama ?? Auth::user()->username),
            ['No', 'Jenis', 'Tanggal', 'Siswa', 'Kelas', 'Keterangan', 'Poin', 'Status'],
            $this->pdfRows($report['rows'])
        );

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-wali-kelas-'.now()->format('Ymd-His').'.pdf"',
            'Content-Length' => (string) strlen($pdf),
        ]);
    }

    /** @return array<string, mixed> */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['nullable', 'in:proses,selesai'],
            'id_kelas' => ['nullable', 'exists:kelas,id_kelas'],
            'jenis' => ['nullable', 'in:semua,konseling,pelanggaran'],
            'keyword' => ['nullable', 'string', 'max:100'],
        ]);
    }

    /** @return array<string, mixed> */
    private function validatedWaliFilters(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['nullable', 'in:proses,selesai'],
            'id_kelas' => [
                'nullable',
                Rule::exists('kelas', 'id_kelas')->where('id_wali_kelas', Auth::id()),
            ],
            'jenis' => ['nullable', 'in:semua,konseling,pelanggaran'],
            'keyword' => ['nullable', 'string', 'max:100'],
        ]);
    }

    /** @param array<string, mixed> $filters @return array<string, mixed> */
    private function buildReport(array $filters, ?array $kelasIds = null): array
    {
        $jenis = $filters['jenis'] ?? 'semua';
        $queryKonseling = Konseling::with(['siswa.kelas', 'guruBk', 'kategori']);
        $queryPelanggaran = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran']);

        if ($kelasIds !== null) {
            $queryKonseling->whereHas('siswa', fn (Builder $query) => $query->whereIn('id_kelas', $kelasIds));
            $queryPelanggaran->whereHas('siswa', fn (Builder $query) => $query->whereIn('id_kelas', $kelasIds));
        }

        $this->applyDateFilters($queryKonseling, $filters);
        $this->applyDateFilters($queryPelanggaran, $filters);

        if (! empty($filters['id_kelas'])) {
            $idKelas = $filters['id_kelas'];
            $queryKonseling->whereHas('siswa', fn (Builder $query) => $query->where('id_kelas', $idKelas));
            $queryPelanggaran->whereHas('siswa', fn (Builder $query) => $query->where('id_kelas', $idKelas));
        }

        if (! empty($filters['status'])) {
            $queryKonseling->where('status_kasus', $filters['status']);
            $queryPelanggaran->whereRaw('1 = 0');
        }

        if (! empty($filters['keyword'])) {
            $keyword = trim($filters['keyword']);
            $queryKonseling->where(function (Builder $query) use ($keyword) {
                $query->where('hasil_konseling', 'like', '%'.$keyword.'%')
                    ->orWhereHas('siswa', fn (Builder $siswa) => $siswa->where('nama_siswa', 'like', '%'.$keyword.'%'))
                    ->orWhereHas('siswa.kelas', fn (Builder $kelas) => $kelas->where('tingkat', 'like', '%'.$keyword.'%')->orWhere('nama_kelas', 'like', '%'.$keyword.'%')->orWhere('jurusan', 'like', '%'.$keyword.'%'))
                    ->orWhereHas('kategori', fn (Builder $kategori) => $kategori->where('nama_pelanggaran', 'like', '%'.$keyword.'%'));
            });
            $queryPelanggaran->where(function (Builder $query) use ($keyword) {
                $query->where('catatan', 'like', '%'.$keyword.'%')
                    ->orWhereHas('siswa', fn (Builder $siswa) => $siswa->where('nama_siswa', 'like', '%'.$keyword.'%'))
                    ->orWhereHas('siswa.kelas', fn (Builder $kelas) => $kelas->where('tingkat', 'like', '%'.$keyword.'%')->orWhere('nama_kelas', 'like', '%'.$keyword.'%')->orWhere('jurusan', 'like', '%'.$keyword.'%'))
                    ->orWhereHas('jenisPelanggaran', fn (Builder $pelanggaran) => $pelanggaran->where('nama_pelanggaran', 'like', '%'.$keyword.'%'));
            });
        }

        $konseling = $jenis === 'pelanggaran' ? collect() : $queryKonseling->latest('tanggal')->get();
        $pelanggaran = $jenis === 'konseling' ? collect() : $queryPelanggaran->latest('tanggal')->get();

        $rows = $this->mapKonseling($konseling)
            ->concat($this->mapPelanggaran($pelanggaran))
            ->sortByDesc('sort_date')
            ->values();

        return [
            'konseling' => $konseling,
            'pelanggaran' => $pelanggaran,
            'rows' => $rows,
            'stats' => [
                'total' => $rows->count(),
                'konseling' => $konseling->count(),
                'pelanggaran' => $pelanggaran->count(),
                'selesai' => $konseling->where('status_kasus', 'selesai')->count(),
                'poin' => $rows->sum('poin'),
            ],
        ];
    }

    private function kelasWali(): Collection
    {
        return Auth::user()->kelasWali()
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();
    }

    /** @param array<string, mixed> $filters */
    private function applyDateFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('tanggal', '>=', $filters['tanggal_mulai']);
        }
        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('tanggal', '<=', $filters['tanggal_selesai']);
        }
    }

    private function mapKonseling(Collection $items): Collection
    {
        return $items->map(fn (Konseling $item) => [
            'jenis' => 'Konseling',
            'tanggal' => $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y') : '-',
            'sort_date' => (string) $item->tanggal,
            'siswa' => $item->siswa->nama_siswa ?? '-',
            'kelas' => $this->classLabel($item->siswa?->kelas),
            'kategori' => $item->kategori->nama_pelanggaran ?? '-',
            'keterangan' => $item->hasil_konseling ?: 'Belum ada hasil konseling',
            'poin' => (int) ($item->kategori->poin ?? 0),
            'status' => ucfirst($item->status_kasus ?? '-'),
            'status_value' => strtolower($item->status_kasus ?? ''),
            'guru' => $item->guruBk->nama ?? $item->guruBk->username ?? '-',
        ]);
    }

    private function mapPelanggaran(Collection $items): Collection
    {
        return $items->map(fn (Pelanggaran $item) => [
            'jenis' => 'Pelanggaran',
            'tanggal' => $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y') : '-',
            'sort_date' => (string) $item->tanggal,
            'siswa' => $item->siswa->nama_siswa ?? '-',
            'kelas' => $this->classLabel($item->siswa?->kelas),
            'kategori' => $item->jenisPelanggaran->nama_pelanggaran ?? '-',
            'keterangan' => $item->catatan ?: 'Tidak ada catatan',
            'poin' => (int) ($item->poin ?? $item->jenisPelanggaran->poin ?? 0),
            'status' => ucfirst(str_replace('_', ' ', $item->status_notifikasi ?? '-')),
            'status_value' => strtolower($item->status_notifikasi ?? ''),
            'guru' => '-',
        ]);
    }

    private function classLabel($kelas): string
    {
        if (! $kelas) {
            return '-';
        }

        return trim(($kelas->tingkat ?? '').' '.($kelas->nama_kelas ?? '').' '.($kelas->jurusan ?? '')) ?: '-';
    }

    /** @param array<string, mixed> $filters */
    private function periodLabel(array $filters): string
    {
        $start = ! empty($filters['tanggal_mulai']) ? Carbon::parse($filters['tanggal_mulai'])->format('d/m/Y') : 'Awal data';
        $end = ! empty($filters['tanggal_selesai']) ? Carbon::parse($filters['tanggal_selesai'])->format('d/m/Y') : 'Sekarang';

        return $start.' - '.$end;
    }

    /** @return array<int, string> */
    private function exportHeaders(): array
    {
        return ['No', 'Jenis Data', 'Tanggal', 'Nama Siswa', 'Kelas', 'Kategori/Keterangan', 'Poin', 'Status', 'Guru BK'];
    }

    /** @return array<int, array<int, scalar|null>> */
    private function exportRows(Collection $rows): array
    {
        return $rows->values()->map(fn (array $row, int $index) => [
            $index + 1,
            $row['jenis'],
            $row['tanggal'],
            $row['siswa'],
            $row['kelas'],
            $row['kategori'].' - '.$row['keterangan'],
            $row['poin'],
            $row['status'],
            $row['guru'],
        ])->all();
    }

    /** @return array<int, array<int, scalar|null>> */
    private function pdfRows(Collection $rows): array
    {
        return $rows->values()->map(fn (array $row, int $index) => [
            $index + 1,
            $row['jenis'],
            $row['tanggal'],
            $row['siswa'],
            $row['kelas'],
            $row['kategori'].': '.$row['keterangan'],
            $row['poin'],
            $row['status'],
        ])->all();
    }
}
