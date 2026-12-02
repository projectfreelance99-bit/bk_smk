<?php

namespace App\Http\Controllers;

use App\Models\JenisPelanggaran;
use App\Support\ServerSideDataTable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class JenisPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('draw')) {
            return ServerSideDataTable::response(
                $request,
                JenisPelanggaran::query(),
                [null, null, 'nama_pelanggaran', 'kategori', 'poin', 'keterangan', null],
                function ($query, string $search) {
                    $query->where('nama_pelanggaran', 'like', '%'.$search.'%')
                        ->orWhere('kategori', 'like', '%'.$search.'%')
                        ->orWhere('poin', 'like', '%'.$search.'%')
                        ->orWhere('keterangan', 'like', '%'.$search.'%');
                },
                'admin.jenis_pelanggaran.index',
                'jenisPelanggaran',
                [],
                'nama_pelanggaran',
                'asc'
            );
        }

        $jenisPelanggaran = collect();

        return view('admin.jenis_pelanggaran.index', compact('jenisPelanggaran'));
    }

    public function create()
    {
        return redirect()->route('admin.jenis_pelanggaran.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'poin' => 'required|integer|min:0',
            'kategori' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        JenisPelanggaran::create([
            'nama_pelanggaran' => $validated['nama_pelanggaran'],
            'poin' => $validated['poin'],
            'kategori' => $validated['kategori'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('admin.jenis_pelanggaran.index')
            ->with('success', 'Data jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return redirect()->route('admin.jenis_pelanggaran.index');
    }

    public function update(Request $request, $id)
    {
        $jenisPelanggaran = JenisPelanggaran::findOrFail($id);

        $validated = $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'poin' => 'required|integer|min:0',
            'kategori' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $jenisPelanggaran->update([
            'nama_pelanggaran' => $validated['nama_pelanggaran'],
            'poin' => $validated['poin'],
            'kategori' => $validated['kategori'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('admin.jenis_pelanggaran.index')
            ->with('success', 'Data jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenisPelanggaran = JenisPelanggaran::findOrFail($id);

        try {
            $jenisPelanggaran->delete();

            return redirect()
                ->route('admin.jenis_pelanggaran.index')
                ->with('success', 'Data jenis pelanggaran berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.jenis_pelanggaran.index')
                ->with('error', 'Data jenis pelanggaran tidak dapat dihapus karena masih digunakan oleh data pelanggaran siswa.');
        }
    }
}
