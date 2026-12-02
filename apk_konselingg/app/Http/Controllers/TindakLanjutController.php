<?php

namespace App\Http\Controllers;

use App\Models\Konseling;
use App\Models\TindakLanjut;
use App\Support\ServerSideDataTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class TindakLanjutController extends Controller
{
    public function adminIndex(Request $request)
    {
        if ($request->has('draw')) {
            return $this->dataTable($request, 'admin.tindak_lanjut.index');
        }

        $tindakLanjut = collect();

        return view('admin.tindak_lanjut.index', compact('tindakLanjut'));
    }

    public function adminShow($id)
    {
        $tindakLanjut = TindakLanjut::with([
            'konseling.siswa.kelas',
            'konseling.guruBk',
            'petugas',
        ])->findOrFail($id);

        return view('admin.tindak_lanjut.show', compact('tindakLanjut'));
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminIndex($request);
        }

        if ($user->role === 'guru_bk') {
            if ($request->has('draw')) {
                return $this->dataTable($request, 'bk.tindak_lanjut.index');
            }

            $tindakLanjut = collect();

            $konseling = Konseling::with([
                'siswa.kelas',
                'guruBk',
            ])
                ->where(fn (Builder $query) => $this->scopeKonselingMilikGuru($query))
                ->latest('id_konseling')
                ->get();

            return view('bk.tindak_lanjut.index', compact(
                'tindakLanjut',
                'konseling'
            ));
        }

        abort(403);
    }

    private function dataTable(Request $request, string $view)
    {
        $isAdmin = $view === 'admin.tindak_lanjut.index';
        $query = TindakLanjut::with([
            'konseling.siswa.kelas',
            'konseling.guruBk',
            'petugas',
        ]);

        if (! $isAdmin) {
            $query->where('id_petugas', Auth::id());
        }

        $studentSearch = fn ($query, string $value) => $query->whereHas(
            'konseling.siswa',
            fn ($siswa) => $siswa->where('nama_siswa', 'like', '%'.$value.'%')
        );

        $columns = $isAdmin
            ? [
                null,
                null,
                ['search' => $studentSearch],
                ['search' => fn ($query, string $value) => $query->whereHas('konseling.siswa.kelas', fn ($kelas) => $kelas->where('tingkat', 'like', '%'.$value.'%')->orWhere('nama_kelas', 'like', '%'.$value.'%')->orWhere('jurusan', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('konseling.guruBk', fn ($guru) => $guru->where('nama', 'like', '%'.$value.'%'))],
                'tindak_lanjut.tanggal_monitoring',
                'tindak_lanjut.tindakan',
                'tindak_lanjut.status',
                null,
            ]
            : [
                null,
                null,
                ['search' => $studentSearch],
                'tindak_lanjut.tanggal_monitoring',
                'tindak_lanjut.tindakan',
                'tindak_lanjut.hasil_monitoring',
                'tindak_lanjut.status',
                null,
            ];

        return ServerSideDataTable::response(
            $request,
            $query,
            $columns,
            function ($query, string $search) {
                $query->where('tindak_lanjut.tanggal_monitoring', 'like', '%'.$search.'%')
                    ->orWhere('tindak_lanjut.tindakan', 'like', '%'.$search.'%')
                    ->orWhere('tindak_lanjut.hasil_monitoring', 'like', '%'.$search.'%')
                    ->orWhere('tindak_lanjut.status', 'like', '%'.$search.'%')
                    ->orWhereHas('konseling.siswa', function ($siswa) use ($search) {
                        $siswa->where('nama_siswa', 'like', '%'.$search.'%')
                            ->orWhereHas('kelas', fn ($kelas) => $kelas->where('tingkat', 'like', '%'.$search.'%')->orWhere('nama_kelas', 'like', '%'.$search.'%')->orWhere('jurusan', 'like', '%'.$search.'%'));
                    })
                    ->orWhereHas('konseling.guruBk', fn ($guru) => $guru->where('nama', 'like', '%'.$search.'%'));
            },
            $view,
            'tindakLanjut',
            $isAdmin ? [] : ['konseling' => collect()],
            'tindak_lanjut.id_tindak_lanjut'
        );
    }

    public function create()
    {
        if (Auth::user()->role !== 'guru_bk') {
            abort(403);
        }

        return redirect()->route('guru_bk.tindak_lanjut.index', [
            'open' => 'create',
            'id_konseling' => request('id_konseling'),
        ]);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'guru_bk') {
            abort(403);
        }

        $request->merge([
            'tanggal_monitoring' => $request->tanggal_monitoring ?? $request->tanggal,
            'hasil_monitoring' => $request->hasil_monitoring ?? $request->hasil,
        ]);

        $validated = $request->validate([
            'id_konseling' => ['required', $this->konselingMilikGuruRule()],
            'tanggal_monitoring' => 'required|date',
            'tindakan' => 'required|string',
            'hasil_monitoring' => 'nullable|string',
            'status' => 'required|in:proses,selesai',
        ]);

        DB::transaction(function () use ($validated) {
            TindakLanjut::create([
                'id_konseling' => $validated['id_konseling'],
                'id_petugas' => Auth::id(),
                'tanggal_monitoring' => $validated['tanggal_monitoring'],
                'tindakan' => $validated['tindakan'],
                'hasil_monitoring' => $validated['hasil_monitoring'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncStatusKonseling((int) $validated['id_konseling']);
        });

        return redirect()
            ->route('guru_bk.tindak_lanjut.index')
            ->with('success', 'Data tindak lanjut berhasil ditambahkan.');
    }

    public function show($id)
    {
        if (Auth::user()->role === 'admin') {
            $tindakLanjut = TindakLanjut::with([
                'konseling.siswa.kelas',
                'konseling.guruBk',
                'petugas',
            ])->findOrFail($id);

            return view('admin.tindak_lanjut.show', compact('tindakLanjut'));
        }

        if (Auth::user()->role === 'guru_bk') {
            $tindakLanjut = $this->pastikanTindakLanjutMilikGuru($id, [
                'konseling.siswa.kelas',
                'konseling.guruBk',
                'petugas',
            ]);

            return view('bk.tindak_lanjut.show', compact('tindakLanjut'));
        }

        abort(403);
    }

    public function edit($id)
    {
        if (Auth::user()->role !== 'guru_bk') {
            abort(403);
        }

        $tindakLanjut = $this->pastikanTindakLanjutMilikGuru($id, [
            'konseling.siswa.kelas',
            'konseling.guruBk',
            'petugas',
        ]);

        $konseling = Konseling::with([
            'siswa.kelas',
            'guruBk',
        ])
            ->where(fn (Builder $query) => $this->scopeKonselingMilikGuru($query))
            ->latest('id_konseling')
            ->get();

        return view('bk.tindak_lanjut.edit', compact(
            'tindakLanjut',
            'konseling'
        ));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'guru_bk') {
            abort(403);
        }

        $tindakLanjut = $this->pastikanTindakLanjutMilikGuru($id);

        $request->merge([
            'tanggal_monitoring' => $request->tanggal_monitoring ?? $request->tanggal,
            'hasil_monitoring' => $request->hasil_monitoring ?? $request->hasil,
        ]);

        $validated = $request->validate([
            'id_konseling' => ['required', $this->konselingMilikGuruRule()],
            'tanggal_monitoring' => 'required|date',
            'tindakan' => 'required|string',
            'hasil_monitoring' => 'nullable|string',
            'status' => 'required|in:proses,selesai',
        ]);

        DB::transaction(function () use ($tindakLanjut, $validated) {
            $idKonselingLama = (int) $tindakLanjut->id_konseling;
            $idKonselingBaru = (int) $validated['id_konseling'];

            $tindakLanjut->update([
                'id_konseling' => $idKonselingBaru,
                'id_petugas' => Auth::id(),
                'tanggal_monitoring' => $validated['tanggal_monitoring'],
                'tindakan' => $validated['tindakan'],
                'hasil_monitoring' => $validated['hasil_monitoring'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncStatusKonseling($idKonselingBaru);

            if ($idKonselingLama !== $idKonselingBaru) {
                $this->syncStatusKonseling($idKonselingLama);
            }
        });

        return redirect()
            ->route('guru_bk.tindak_lanjut.index')
            ->with('success', 'Data tindak lanjut berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'guru_bk') {
            abort(403);
        }

        $tindakLanjut = $this->pastikanTindakLanjutMilikGuru($id);

        try {
            DB::transaction(function () use ($tindakLanjut) {
                $idKonseling = (int) $tindakLanjut->id_konseling;

                $tindakLanjut->delete();
                $this->syncStatusKonseling($idKonseling);
            });

            return redirect()
                ->route('guru_bk.tindak_lanjut.index')
                ->with('success', 'Data tindak lanjut berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('guru_bk.tindak_lanjut.index')
                ->with('error', 'Data tindak lanjut tidak dapat dihapus karena masih memiliki relasi data lain.');
        }
    }

    private function scopeKonselingMilikGuru(Builder $query): Builder
    {
        return $query->where('id_user_bk', Auth::id())
            ->orWhere(function (Builder $query) {
                $query->whereNull('id_user_bk')
                    ->where('id_guru_bk', Auth::id());
            });
    }

    private function konselingMilikGuruRule(): Exists
    {
        return Rule::exists('konseling_siswa', 'id_konseling')
            ->where(function ($query) {
                $query->where('id_user_bk', Auth::id())
                    ->orWhere(function ($query) {
                        $query->whereNull('id_user_bk')
                            ->where('id_guru_bk', Auth::id());
                    });
            });
    }

    /** @param array<int, string> $with */
    private function pastikanTindakLanjutMilikGuru($id, array $with = []): TindakLanjut
    {
        return TindakLanjut::with($with)
            ->where('id_petugas', Auth::id())
            ->whereHas('konseling', fn (Builder $query) => $this->scopeKonselingMilikGuru($query))
            ->findOrFail($id);
    }

    private function syncStatusKonseling(int $idKonseling): void
    {
        $status = TindakLanjut::where('id_konseling', $idKonseling)
            ->latest('tanggal_monitoring')
            ->latest('id_tindak_lanjut')
            ->value('status') ?? 'proses';

        Konseling::where('id_konseling', $idKonseling)
            ->update(['status_kasus' => $status]);
    }
}
