@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/wali-kelas.css') }}?v={{ filemtime(public_path('assets/css/wali-kelas.css')) }}">

    <div class="wk-page">
        <div class="wk-breadcrumb">
            <a href="{{ route('wali_kelas.dashboard') }}"><i class="fa fa-home"></i> Dashboard</a>
            <i class="fa fa-chevron-right"></i><a href="{{ route('wali_kelas.siswa.index') }}">Data Siswa</a>
            <i class="fa fa-chevron-right"></i><span>Detail</span>
        </div>

        <header class="wk-page-head">
            <div><h1>Detail Siswa</h1><p>Riwayat siswa pada kelas yang menjadi tanggung jawab Anda.</p></div>
            <a href="{{ route('wali_kelas.siswa.index') }}" class="wk-btn wk-btn-outline"><i class="fa fa-arrow-left"></i> Kembali</a>
        </header>

        <section class="wk-profile-card">
            <span class="wk-profile-avatar">{{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}</span>
            <div class="wk-profile-main">
                <h2>{{ $siswa->nama_siswa }}</h2>
                <p>{{ trim(($siswa->kelas->tingkat ?? '').' '.($siswa->kelas->nama_kelas ?? '').' '.($siswa->kelas->jurusan ?? '')) }}</p>
            </div>
            <div class="wk-profile-meta"><span>Total Poin</span><strong>{{ number_format($siswa->total_skor ?? 0) }}</strong></div>
        </section>

        <div class="wk-detail-grid">
            <section class="wk-card">
                <div class="wk-card-head"><div><h2>Informasi Siswa</h2><p>Data dasar siswa dan orang tua.</p></div></div>
                <dl class="wk-definition">
                    <div><dt>Nama Lengkap</dt><dd>{{ $siswa->nama_siswa }}</dd></div>
                    <div><dt>Kelas</dt><dd>{{ trim(($siswa->kelas->tingkat ?? '').' '.($siswa->kelas->nama_kelas ?? '').' '.($siswa->kelas->jurusan ?? '')) }}</dd></div>
                    <div><dt>Jenis Kelamin</dt><dd>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                    <div><dt>No. WhatsApp Orang Tua</dt><dd>{{ $siswa->no_ortu }}</dd></div>
                    <div><dt>Status</dt><dd>{{ ucfirst($siswa->status ?? 'aktif') }}</dd></div>
                </dl>
            </section>

            <section class="wk-card">
                <div class="wk-card-head"><div><h2>Ringkasan</h2><p>Jumlah aktivitas siswa.</p></div></div>
                <div class="wk-mini-stats">
                    <article><i class="fa fa-comments"></i><span>Konseling</span><strong>{{ $siswa->konseling->count() }}</strong></article>
                    <article><i class="fa fa-exclamation-triangle"></i><span>Pelanggaran</span><strong>{{ $siswa->pelanggaran->count() }}</strong></article>
                    <article><i class="fa fa-star"></i><span>Total Poin</span><strong>{{ number_format($siswa->total_skor ?? 0) }}</strong></article>
                </div>
            </section>
        </div>

        <section class="wk-card">
            <div class="wk-card-head"><div><h2>Riwayat Konseling</h2><p>Catatan konseling siswa dari guru BK.</p></div></div>
            <div class="wk-table-wrap">
                <table class="wk-table sibk-card-table">
                    <thead><tr><th>No</th><th>Tanggal</th><th>Kategori</th><th>Guru BK</th><th>Hasil Konseling</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($siswa->konseling as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td><td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->kategori->nama_pelanggaran ?? '-' }}</td><td>{{ $item->guruBk->nama ?? '-' }}</td>
                                <td>{{ $item->hasil_konseling ?: 'Belum ada hasil konseling' }}</td>
                                <td><span class="wk-status wk-status-{{ $item->status_kasus === 'selesai' ? 'success' : 'process' }}">{{ ucfirst($item->status_kasus) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="wk-empty-cell">Belum ada riwayat konseling.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="wk-card">
            <div class="wk-card-head"><div><h2>Riwayat Pelanggaran</h2><p>Catatan pelanggaran dan poin siswa.</p></div></div>
            <div class="wk-table-wrap">
                <table class="wk-table sibk-card-table">
                    <thead><tr><th>No</th><th>Tanggal</th><th>Jenis Pelanggaran</th><th>Catatan</th><th>Poin</th></tr></thead>
                    <tbody>
                        @forelse ($siswa->pelanggaran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td><td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}</td><td>{{ $item->catatan ?: '-' }}</td>
                                <td><span class="wk-point">{{ number_format($item->poin) }} Poin</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="wk-empty-cell">Belum ada riwayat pelanggaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
