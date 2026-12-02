<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $jumlahSiswa = Siswa::count();

        $jumlahKelas = Kelas::count();

        $jumlahGuruBk = User::where('role', 'guru_bk')->count();

        $jumlahWaliKelas = User::where('role', 'wali_kelas')->count();

        $jumlahKonseling = Konseling::count();

        $jumlahPelanggaran = Pelanggaran::count();

        $konselingTerbaru = Konseling::with([
            'siswa.kelas',
            'guruBk',
        ])
            ->latest('id_konseling')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'jumlahSiswa',
            'jumlahKelas',
            'jumlahGuruBk',
            'jumlahWaliKelas',
            'jumlahKonseling',
            'jumlahPelanggaran',
            'konselingTerbaru'
        ));
    }

    public function guruBk()
    {
        $jumlahSiswa = Siswa::count();

        $jumlahKonseling = Konseling::where('id_user_bk', Auth::id())
            ->count();

        $jumlahTindakLanjut = TindakLanjut::whereHas('konseling', function ($query) {
            $query->where('id_user_bk', Auth::id());
        })
            ->count();

        $jumlahPelanggaran = Pelanggaran::count();

        $konselingTerbaru = Konseling::with([
            'siswa.kelas',
            'guruBk',
        ])
            ->where('id_user_bk', Auth::id())
            ->latest('id_konseling')
            ->take(5)
            ->get();

        return view('bk.dashboard.index', compact(
            'jumlahSiswa',
            'jumlahKonseling',
            'jumlahTindakLanjut',
            'jumlahPelanggaran',
            'konselingTerbaru'
        ));
    }

    public function bk()
    {
        return $this->guruBk();
    }

    public function waliKelas()
    {
        $user = Auth::user();

        $kelas = $user->kelasWali()
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $kelas->pluck('id_kelas');

        $jumlahKelas = $kelas->count();

        $jumlahSiswa = Siswa::whereIn('id_kelas', $kelasIds)
            ->count();

        $jumlahKonseling = Konseling::whereHas('siswa', function ($query) use ($kelasIds) {
            $query->whereIn('id_kelas', $kelasIds);
        })
            ->count();

        $jumlahPelanggaran = Pelanggaran::whereHas('siswa', function ($query) use ($kelasIds) {
            $query->whereIn('id_kelas', $kelasIds);
        })
            ->count();

        $siswaTerbaru = Siswa::with('kelas')
            ->whereIn('id_kelas', $kelasIds)
            ->latest('id_siswa')
            ->take(5)
            ->get();

        $konselingTerbaru = Konseling::with(['siswa.kelas', 'kategori', 'guruBk'])
            ->whereHas('siswa', function ($query) use ($kelasIds) {
                $query->whereIn('id_kelas', $kelasIds);
            })
            ->latest('id_konseling')
            ->take(5)
            ->get();

        return view('walikelas.dashboard.index', compact(
            'kelas',
            'jumlahKelas',
            'jumlahSiswa',
            'jumlahKonseling',
            'jumlahPelanggaran',
            'siswaTerbaru',
            'konselingTerbaru'
        ));
    }
}
