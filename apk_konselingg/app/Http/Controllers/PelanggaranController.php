<?php

namespace App\Http\Controllers;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Support\ServerSideDataTable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()->role;

        if ($request->has('draw') && in_array($role, ['admin', 'guru_bk'], true)) {
            $view = 'admin.pelanggaran.index';

            return ServerSideDataTable::response(
                $request,
                Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran']),
                [
                    null,
                    null,
                    [
                        'search' => fn ($query, string $value) => $query->whereHas(
                            'siswa',
                            fn ($siswa) => $siswa->where('nama_siswa', 'like', '%'.$value.'%')
                        ),
                    ],
                    [
                        'search' => function ($query, string $value) {
                            $query->whereHas('siswa.kelas', function ($kelas) use ($value) {
                                $kelas->whereRaw(
                                    "TRIM(CONCAT_WS(' ', tingkat, nama_kelas, jurusan)) LIKE ?",
                                    ['%'.$value.'%']
                                );
                            });
                        },
                    ],
                    [
                        'search' => fn ($query, string $value) => $query->whereHas(
                            'jenisPelanggaran',
                            fn ($jenis) => $jenis->where('nama_pelanggaran', 'like', '%'.$value.'%')
                        ),
                    ],
                    'pelanggaran_siswa.tanggal',
                    'pelanggaran_siswa.poin',
                    [
                        'search' => function ($query, string $value) {
                            $statuses = [
                                'Segera' => 'immediate',
                                'Terjadwal' => 'delayed',
                                'Terkirim' => 'sent',
                                'Belum Ada' => null,
                            ];

                            $status = $statuses[$value] ?? $value;
                            $status === null
                                ? $query->whereNull('pelanggaran_siswa.status_notifikasi')
                                : $query->where('pelanggaran_siswa.status_notifikasi', $status);
                        },
                        'order' => 'pelanggaran_siswa.status_notifikasi',
                    ],
                    null,
                ],
                function ($query, string $search) {
                    $query->where('pelanggaran_siswa.tanggal', 'like', '%'.$search.'%')
                        ->orWhere('pelanggaran_siswa.poin', 'like', '%'.$search.'%')
                        ->orWhere('pelanggaran_siswa.status_notifikasi', 'like', '%'.$search.'%')
                        ->orWhereHas('siswa', function ($siswa) use ($search) {
                            $siswa->where('nama_siswa', 'like', '%'.$search.'%')
                                ->orWhereHas('kelas', function ($kelas) use ($search) {
                                    $kelas->where('tingkat', 'like', '%'.$search.'%')
                                        ->orWhere('nama_kelas', 'like', '%'.$search.'%')
                                        ->orWhere('jurusan', 'like', '%'.$search.'%');
                                });
                        })
                        ->orWhereHas('jenisPelanggaran', fn ($jenis) => $jenis->where('nama_pelanggaran', 'like', '%'.$search.'%'));
                },
                $view,
                'pelanggaran',
                [
                    'siswa' => collect(),
                    'kelas' => collect(),
                    'jenisPelanggaran' => collect(),
                ],
                'pelanggaran_siswa.id_pelanggaran'
            );
        }

        $pelanggaran = collect();

        $siswa = Siswa::with('kelas')
            ->orderBy('nama_siswa')
            ->get();

        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $jenisPelanggaran = JenisPelanggaran::orderBy('nama_pelanggaran')
            ->get();

        if ($role === 'admin') {
            return view('admin.pelanggaran.index', compact(
                'pelanggaran',
                'siswa',
                'kelas',
                'jenisPelanggaran'
            ));
        }

        if ($role === 'guru_bk') {
            return view('admin.pelanggaran.index', compact(
                'pelanggaran',
                'siswa',
                'kelas',
                'jenisPelanggaran'
            ));
        }

        abort(403);
    }

    public function create()
    {
        return redirect()->route($this->indexRoute());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_siswa' => 'required|integer|exists:siswa,id_siswa',
            'id_jenis_pelanggaran' => 'required|integer|exists:jenis_pelanggaran,id',
            'tanggal' => 'required|date',
            'poin' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        $jenis = JenisPelanggaran::findOrFail($validated['id_jenis_pelanggaran']);

        $poin = $validated['poin'] ?? $jenis->poin ?? 0;

        Pelanggaran::create([
            'id_siswa' => $validated['id_siswa'],
            'id_jenis_pelanggaran' => $validated['id_jenis_pelanggaran'],
            'tanggal' => $validated['tanggal'],
            'poin' => $poin,
            'catatan' => $validated['catatan'] ?? null,
            'status_notifikasi' => 'immediate',
            'jadwal_kirim' => null,
        ]);

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Data pelanggaran siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return redirect()->route($this->indexRoute());
    }

    public function update(Request $request, $id)
    {
        $pelanggaran = Pelanggaran::findOrFail($id);

        $validated = $request->validate([
            'id_siswa' => 'required|integer|exists:siswa,id_siswa',
            'id_jenis_pelanggaran' => 'required|integer|exists:jenis_pelanggaran,id',
            'tanggal' => 'required|date',
            'poin' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string',
            'status_notifikasi' => 'nullable|in:immediate,delayed,sent',
            'jadwal_kirim' => 'nullable|date',
        ]);

        $jenis = JenisPelanggaran::findOrFail($validated['id_jenis_pelanggaran']);

        $poin = $validated['poin'] ?? $jenis->poin ?? 0;

        $statusNotifikasi = $validated['status_notifikasi'] ?? $pelanggaran->status_notifikasi ?? 'immediate';

        $jadwalKirim = null;

        if ($statusNotifikasi === 'delayed') {
            $jadwalKirim = $validated['jadwal_kirim'] ?? null;
        }

        $pelanggaran->update([
            'id_siswa' => $validated['id_siswa'],
            'id_jenis_pelanggaran' => $validated['id_jenis_pelanggaran'],
            'tanggal' => $validated['tanggal'],
            'poin' => $poin,
            'catatan' => $validated['catatan'] ?? null,
            'status_notifikasi' => $statusNotifikasi,
            'jadwal_kirim' => $jadwalKirim,
        ]);

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Data pelanggaran siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggaran = Pelanggaran::findOrFail($id);

        try {
            $pelanggaran->delete();

            return redirect()
                ->route($this->indexRoute())
                ->with('success', 'Data pelanggaran siswa berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route($this->indexRoute())
                ->with('error', 'Data pelanggaran tidak dapat dihapus karena masih memiliki relasi data lain.');
        }
    }

    private function indexRoute()
    {
        if (Auth::user()->role === 'admin') {
            return 'admin.pelanggaran.index';
        }

        if (Auth::user()->role === 'guru_bk') {
            return 'guru_bk.pelanggaran.index';
        }

        abort(403);
    }
}
