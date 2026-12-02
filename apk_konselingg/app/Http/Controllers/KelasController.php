<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use App\Support\ServerSideDataTable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('draw')) {
            return ServerSideDataTable::response(
                $request,
                Kelas::with('waliKelas'),
                [
                    null,
                    null,
                    'kelas.tingkat',
                    'kelas.nama_kelas',
                    'kelas.jurusan',
                    [
                        'search' => function ($query, string $value, bool $exact) {
                            $query->whereHas('waliKelas', function ($wali) use ($value, $exact) {
                                $exact
                                    ? $wali->where('nama', $value)
                                    : $wali->where('nama', 'like', '%'.$value.'%');
                            });
                        },
                    ],
                    null,
                ],
                function ($query, string $search) {
                    $query->where('kelas.tingkat', 'like', '%'.$search.'%')
                        ->orWhere('kelas.nama_kelas', 'like', '%'.$search.'%')
                        ->orWhere('kelas.jurusan', 'like', '%'.$search.'%')
                        ->orWhereHas('waliKelas', fn ($wali) => $wali->where('nama', 'like', '%'.$search.'%'));
                },
                'admin.kelas.index',
                'kelas',
                ['waliKelas' => collect()],
                'kelas.tingkat',
                'asc'
            );
        }

        $kelas = collect();

        $waliKelas = User::where('role', 'wali_kelas')
            ->orderBy('nama')
            ->get();

        return view('admin.kelas.index', compact('kelas', 'waliKelas'));
    }

    public function create()
    {
        return redirect()->route('admin.kelas.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tingkat' => 'required|string|max:20',
            'nama_kelas' => 'required|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'id_wali_kelas' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'wali_kelas'),
            ],
        ]);

        $validated['jurusan'] = $validated['jurusan'] ?? null;
        $validated['id_wali_kelas'] = $validated['id_wali_kelas'] ?? null;

        Kelas::create($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return redirect()->route('admin.kelas.index');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'tingkat' => 'required|string|max:20',
            'nama_kelas' => 'required|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'id_wali_kelas' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'wali_kelas'),
            ],
        ]);

        $validated['jurusan'] = $validated['jurusan'] ?? null;
        $validated['id_wali_kelas'] = $validated['id_wali_kelas'] ?? null;

        $kelas->update($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        try {
            $kelas->delete();

            return redirect()
                ->route('admin.kelas.index')
                ->with('success', 'Data kelas berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Data kelas tidak dapat dihapus karena masih digunakan oleh data siswa.');
        }
    }
}
