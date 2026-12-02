<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisPelanggaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KonselingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TemplateWhatsappController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.proses');

Route::get('/dashboard', function () {

    $role = Auth::user()->role;

    if ($role == 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role == 'guru_bk') {
        return redirect()->route('guru_bk.dashboard');
    }

    if ($role == 'wali_kelas') {
        return redirect()->route('wali_kelas.dashboard');
    }

    abort(403);

})->middleware('auth')->name('dashboard');

// ADMIN

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');

        Route::get('/user', [UserController::class, 'index'])
            ->name('user.index');

        Route::get('/user/create', [UserController::class, 'create'])
            ->name('user.create');

        Route::post('/user/store', [UserController::class, 'store'])
            ->name('user.store');

        Route::get('/user/edit/{id}', [UserController::class, 'edit'])
            ->name('user.edit');

        Route::put('/user/update/{id}', [UserController::class, 'update'])
            ->name('user.update');

        Route::delete('/user/delete/{id}', [UserController::class, 'destroy'])
            ->name('user.delete');

        Route::get('/kelas', [KelasController::class, 'index'])
            ->name('kelas.index');

        Route::get('/kelas/create', [KelasController::class, 'create'])
            ->name('kelas.create');

        Route::post('/kelas/store', [KelasController::class, 'store'])
            ->name('kelas.store');

        Route::get('/kelas/edit/{id}', [KelasController::class, 'edit'])
            ->name('kelas.edit');

        Route::put('/kelas/update/{id}', [KelasController::class, 'update'])
            ->name('kelas.update');

        Route::delete('/kelas/delete/{id}', [KelasController::class, 'destroy'])
            ->name('kelas.delete');

        Route::get('/siswa', [SiswaController::class, 'index'])
            ->name('siswa.index');

        Route::get('/siswa/create', [SiswaController::class, 'create'])
            ->name('siswa.create');

        Route::post('/siswa/store', [SiswaController::class, 'store'])
            ->name('siswa.store');

        Route::get('/siswa/show/{id}', [SiswaController::class, 'show'])
            ->name('siswa.show');

        Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit'])
            ->name('siswa.edit');

        Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])
            ->name('siswa.update');

        Route::delete('/siswa/delete/{id}', [SiswaController::class, 'destroy'])
            ->name('siswa.delete');

        Route::get('/jenis-pelanggaran', [JenisPelanggaranController::class, 'index'])
            ->name('jenis_pelanggaran.index');

        Route::get('/jenis-pelanggaran/create', [JenisPelanggaranController::class, 'create'])
            ->name('jenis_pelanggaran.create');

        Route::post('/jenis-pelanggaran/store', [JenisPelanggaranController::class, 'store'])
            ->name('jenis_pelanggaran.store');

        Route::get('/jenis-pelanggaran/edit/{id}', [JenisPelanggaranController::class, 'edit'])
            ->name('jenis_pelanggaran.edit');

        Route::put('/jenis-pelanggaran/update/{id}', [JenisPelanggaranController::class, 'update'])
            ->name('jenis_pelanggaran.update');

        Route::delete('/jenis-pelanggaran/delete/{id}', [JenisPelanggaranController::class, 'destroy'])
            ->name('jenis_pelanggaran.delete');

        Route::get('/kategori-konseling', [KategoriKonselingController::class, 'index'])
            ->name('kategori_konseling.index');

        Route::get('/kategori-konseling/create', [KategoriKonselingController::class, 'create'])
            ->name('kategori_konseling.create');

        Route::post('/kategori-konseling/store', [KategoriKonselingController::class, 'store'])
            ->name('kategori_konseling.store');

        Route::get('/kategori-konseling/edit/{id}', [KategoriKonselingController::class, 'edit'])
            ->name('kategori_konseling.edit');

        Route::put('/kategori-konseling/update/{id}', [KategoriKonselingController::class, 'update'])
            ->name('kategori_konseling.update');

        Route::delete('/kategori-konseling/delete/{id}', [KategoriKonselingController::class, 'destroy'])
            ->name('kategori_konseling.delete');

        Route::get('/pelanggaran', [PelanggaranController::class, 'index'])
            ->name('pelanggaran.index');

        Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])
            ->name('pelanggaran.create');

        Route::post('/pelanggaran/store', [PelanggaranController::class, 'store'])
            ->name('pelanggaran.store');

        Route::get('/pelanggaran/edit/{id}', [PelanggaranController::class, 'edit'])
            ->name('pelanggaran.edit');

        Route::put('/pelanggaran/update/{id}', [PelanggaranController::class, 'update'])
            ->name('pelanggaran.update');

        Route::delete('/pelanggaran/delete/{id}', [PelanggaranController::class, 'destroy'])
            ->name('pelanggaran.delete');

        Route::get('/konseling', [KonselingController::class, 'adminIndex'])
            ->name('konseling.index');

        Route::get('/konseling/show/{id}', [KonselingController::class, 'adminShow'])
            ->name('konseling.show');

        Route::get('/tindak-lanjut', [TindakLanjutController::class, 'adminIndex'])
            ->name('tindak_lanjut.index');

        Route::get('/tindak-lanjut/show/{id}', [TindakLanjutController::class, 'adminShow'])
            ->name('tindak_lanjut.show');

        Route::get('/notifikasi', [WhatsAppController::class, 'index'])
            ->name('notifikasi.index');

        Route::get('/notifikasi/show/{id}', [WhatsAppController::class, 'show'])
            ->name('notifikasi.show');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

    });

// GURU BK

Route::middleware(['auth', 'role:guru_bk'])
    ->prefix('guru-bk')
    ->name('guru_bk.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'guruBk'])
            ->name('dashboard');

        Route::get('/siswa', [SiswaController::class, 'index'])
            ->name('siswa.index');

        Route::get('/siswa/create', [SiswaController::class, 'create'])
            ->name('siswa.create');

        Route::post('/siswa/store', [SiswaController::class, 'store'])
            ->name('siswa.store');

        Route::get('/siswa/show/{id}', [SiswaController::class, 'show'])
            ->name('siswa.show');

        Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit'])
            ->name('siswa.edit');

        Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])
            ->name('siswa.update');

        Route::delete('/siswa/delete/{id}', [SiswaController::class, 'destroy'])
            ->name('siswa.delete');

        Route::get('/konseling', [KonselingController::class, 'index'])
            ->name('konseling.index');

        Route::get('/konseling/create', [KonselingController::class, 'create'])
            ->name('konseling.create');

        Route::post('/konseling/store', [KonselingController::class, 'store'])
            ->name('konseling.store');

        Route::get('/konseling/show/{id}', [KonselingController::class, 'show'])
            ->name('konseling.show');

        Route::get('/konseling/edit/{id}', [KonselingController::class, 'edit'])
            ->name('konseling.edit');

        Route::put('/konseling/update/{id}', [KonselingController::class, 'update'])
            ->name('konseling.update');

        Route::delete('/konseling/delete/{id}', [KonselingController::class, 'destroy'])
            ->name('konseling.delete');

        Route::get('/tindak-lanjut', [TindakLanjutController::class, 'index'])
            ->name('tindak_lanjut.index');

        Route::get('/tindak-lanjut/create', [TindakLanjutController::class, 'create'])
            ->name('tindak_lanjut.create');

        Route::post('/tindak-lanjut/store', [TindakLanjutController::class, 'store'])
            ->name('tindak_lanjut.store');

        Route::get('/tindak-lanjut/show/{id}', [TindakLanjutController::class, 'show'])
            ->name('tindak_lanjut.show');

        Route::get('/tindak-lanjut/edit/{id}', [TindakLanjutController::class, 'edit'])
            ->name('tindak_lanjut.edit');

        Route::put('/tindak-lanjut/update/{id}', [TindakLanjutController::class, 'update'])
            ->name('tindak_lanjut.update');

        Route::delete('/tindak-lanjut/delete/{id}', [TindakLanjutController::class, 'destroy'])
            ->name('tindak_lanjut.delete');

        Route::get('/pelanggaran', [PelanggaranController::class, 'index'])
            ->name('pelanggaran.index');

        Route::get('/pelanggaran/create', [PelanggaranController::class, 'create'])
            ->name('pelanggaran.create');

        Route::post('/pelanggaran/store', [PelanggaranController::class, 'store'])
            ->name('pelanggaran.store');

        Route::get('/pelanggaran/edit/{id}', [PelanggaranController::class, 'edit'])
            ->name('pelanggaran.edit');

        Route::put('/pelanggaran/update/{id}', [PelanggaranController::class, 'update'])
            ->name('pelanggaran.update');

        Route::delete('/pelanggaran/delete/{id}', [PelanggaranController::class, 'destroy'])
            ->name('pelanggaran.delete');

        Route::post('/konseling/{id}/whatsapp', [WhatsAppController::class, 'send'])
            ->name('whatsapp');

        Route::get('/template-whatsapp', [TemplateWhatsappController::class, 'index'])
            ->name('template_whatsapp.index');

        Route::post('/template-whatsapp', [TemplateWhatsappController::class, 'store'])
            ->name('template_whatsapp.store');

        Route::put('/template-whatsapp/{id}', [TemplateWhatsappController::class, 'update'])
            ->name('template_whatsapp.update');

        Route::patch('/template-whatsapp/{id}/utama', [TemplateWhatsappController::class, 'setDefault'])
            ->name('template_whatsapp.default');

        Route::delete('/template-whatsapp/{id}', [TemplateWhatsappController::class, 'destroy'])
            ->name('template_whatsapp.destroy');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])
            ->name('laporan.export.excel');

        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.export.pdf');

    });

// WALI KELAS

Route::middleware(['auth', 'role:wali_kelas'])
    ->prefix('wali-kelas')
    ->name('wali_kelas.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'waliKelas'])
            ->name('dashboard');

        Route::get('/siswa', [SiswaController::class, 'kelasSaya'])
            ->name('siswa.index');

        Route::get('/siswa/{id}', [SiswaController::class, 'show'])
            ->whereNumber('id')
            ->name('siswa.show');

        Route::get('/monitoring', [KonselingController::class, 'monitoring'])
            ->name('monitoring');

        Route::get('/laporan', [LaporanController::class, 'kelas'])
            ->name('laporan');

        Route::get('/laporan/export/excel', [LaporanController::class, 'exportKelasExcel'])
            ->name('laporan.export.excel');

        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportKelasPdf'])
            ->name('laporan.export.pdf');
    });

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
