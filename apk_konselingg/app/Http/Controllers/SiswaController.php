<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Support\ServerSideDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($request->has('draw') && in_array($user->role, ['admin', 'guru_bk'], true)) {
            $view = $user->role === 'admin' ? 'admin.siswa.index' : 'bk.siswa.index';

            return ServerSideDataTable::response(
                $request,
                Siswa::with('kelas'),
                [
                    null,
                    null,
                    'siswa.nama_siswa',
                    [
                        'search' => function ($query, string $value) {
                            $query->whereHas('kelas', function ($kelas) use ($value) {
                                $kelas->whereRaw(
                                    "TRIM(CONCAT_WS(' ', tingkat, nama_kelas, jurusan)) LIKE ?",
                                    ['%'.$value.'%']
                                );
                            });
                        },
                    ],
                    [
                        'search' => function ($query, string $value) {
                            $genders = ['Laki-laki' => 'L', 'Perempuan' => 'P'];
                            $query->where('siswa.jenis_kelamin', $genders[$value] ?? $value);
                        },
                        'order' => 'siswa.jenis_kelamin',
                    ],
                    'siswa.no_ortu',
                    null,
                ],
                function ($query, string $search) {
                    $query->where('siswa.nama_siswa', 'like', '%'.$search.'%')
                        ->orWhere('siswa.jenis_kelamin', 'like', '%'.$search.'%')
                        ->orWhere('siswa.no_ortu', 'like', '%'.$search.'%')
                        ->orWhereHas('kelas', function ($kelas) use ($search) {
                            $kelas->where('tingkat', 'like', '%'.$search.'%')
                                ->orWhere('nama_kelas', 'like', '%'.$search.'%')
                                ->orWhere('jurusan', 'like', '%'.$search.'%');
                        });
                },
                $view,
                'siswa',
                ['kelas' => collect()],
                'siswa.id_siswa'
            );
        }

        if ($user->role === 'admin') {

            $siswa = collect();

            $kelas = Kelas::orderBy('tingkat')
                ->orderBy('nama_kelas')
                ->get();

            return view('admin.siswa.index', compact(
                'siswa',
                'kelas'
            ));
        }

        if ($user->role === 'guru_bk') {

            $siswa = collect();

            $kelas = Kelas::orderBy('tingkat')
                ->orderBy('nama_kelas')
                ->get();

            return view('bk.siswa.index', compact(
                'siswa',
                'kelas'
            ));
        }

        if ($user->role === 'wali_kelas') {
            return $this->kelasSaya();
        }

        abort(403);
    }

    public function kelasSaya()
    {
        $siswa = Siswa::with('kelas')
            ->withCount(['konseling', 'pelanggaran'])
            ->withTotalSkor()
            ->whereHas('kelas', function ($query) {
                $query->where('id_wali_kelas', Auth::id());
            })
            ->latest('id_siswa')
            ->get();

        $kelas = Auth::user()->kelasWali()
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view(
            'walikelas.siswa.index',
            compact('siswa', 'kelas')
        );
    }

    public function create()
    {
        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        if (Auth::user()->role === 'admin') {

            return view(
                'admin.siswa.create',
                compact('kelas')
            );
        }

        if (Auth::user()->role === 'guru_bk') {

            return view(
                'bk.siswa.create',
                compact('kelas')
            );
        }

        abort(403);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'jenis_kelamin' => 'required|in:L,P',
            'no_ortu' => 'required|string|max:20',
        ]);

        Siswa::create($validated);

        return match (Auth::user()->role) {

            'admin' => redirect()
                ->route('admin.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil ditambahkan.'
                ),

            'guru_bk' => redirect()
                ->route('guru_bk.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil ditambahkan.'
                ),

            default => abort(403),
        };
    }

    public function show($id)
    {
        $query = Siswa::with([
            'kelas',
            'konseling' => fn ($query) => $query->with(['kategori', 'guruBk'])->latest('tanggal'),
            'pelanggaran' => fn ($query) => $query->with('jenisPelanggaran')->latest('tanggal'),
        ])->withTotalSkor();

        if (Auth::user()->role === 'wali_kelas') {
            $query->whereHas('kelas', function ($kelas) {
                $kelas->where('id_wali_kelas', Auth::id());
            });
        }

        $siswa = $query->findOrFail($id);

        return match (Auth::user()->role) {

            'admin' => view(
                'admin.siswa.show',
                compact('siswa')
            ),

            'guru_bk' => view(
                'bk.siswa.show',
                compact('siswa')
            ),

            'wali_kelas' => view(
                'walikelas.siswa.show',
                compact('siswa')
            ),

            default => abort(403),
        };
    }

    public function edit($id)
    {
        $siswa = Siswa::with('kelas')
            ->findOrFail($id);

        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return match (Auth::user()->role) {

            'admin' => view(
                'admin.siswa.edit',
                compact('siswa', 'kelas')
            ),

            'guru_bk' => view(
                'bk.siswa.edit',
                compact('siswa', 'kelas')
            ),

            default => abort(403),
        };
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'jenis_kelamin' => 'required|in:L,P',
            'no_ortu' => 'required|string|max:20',
        ]);

        $siswa->update($validated);

        return match (Auth::user()->role) {

            'admin' => redirect()
                ->route('admin.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil diperbarui.'
                ),

            'guru_bk' => redirect()
                ->route('guru_bk.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil diperbarui.'
                ),

            default => abort(403),
        };
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->delete();

        return match (Auth::user()->role) {

            'admin' => redirect()
                ->route('admin.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil dihapus.'
                ),

            'guru_bk' => redirect()
                ->route('guru_bk.siswa.index')
                ->with(
                    'success',
                    'Data siswa berhasil dihapus.'
                ),

            default => abort(403),
        };
    }
}
