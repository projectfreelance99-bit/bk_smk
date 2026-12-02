@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/wali-kelas.css') }}?v={{ filemtime(public_path('assets/css/wali-kelas.css')) }}">

    <div class="wk-page">
        <section class="wk-hero">
            <div>
                <span class="wk-eyebrow"><i class="fa fa-chalkboard-teacher"></i> Dashboard Wali Kelas</span>
                <h1>Selamat datang, {{ auth()->user()->nama }}</h1>
                <p>Pantau siswa, konseling, dan pelanggaran hanya dari kelas yang menjadi tanggung jawab Anda.</p>
            </div>
            <a href="{{ route('wali_kelas.monitoring') }}" class="wk-btn wk-btn-light">
                <i class="fa fa-eye"></i> Lihat Monitoring
            </a>
        </section>

        @if ($kelas->isEmpty())
            <div class="wk-alert wk-alert-warning">
                <i class="fa fa-exclamation-triangle"></i>
                <div>
                    <strong>Kelas belum ditetapkan</strong>
                    <span>Hubungi administrator agar akun Anda ditetapkan sebagai wali pada data kelas.</span>
                </div>
            </div>
        @endif

        <section class="wk-stats">
            <article class="wk-stat wk-stat-purple">
                <span class="wk-stat-icon"><i class="fa fa-school"></i></span>
                <div><span>Kelas Diampu</span><strong>{{ number_format($jumlahKelas) }}</strong></div>
            </article>
            <article class="wk-stat wk-stat-teal">
                <span class="wk-stat-icon"><i class="fa fa-users"></i></span>
                <div><span>Total Siswa</span><strong>{{ number_format($jumlahSiswa) }}</strong></div>
            </article>
            <article class="wk-stat wk-stat-blue">
                <span class="wk-stat-icon"><i class="fa fa-comments"></i></span>
                <div><span>Data Konseling</span><strong>{{ number_format($jumlahKonseling) }}</strong></div>
            </article>
            <article class="wk-stat wk-stat-orange">
                <span class="wk-stat-icon"><i class="fa fa-exclamation-triangle"></i></span>
                <div><span>Pelanggaran</span><strong>{{ number_format($jumlahPelanggaran) }}</strong></div>
            </article>
        </section>

        <section class="wk-card wk-class-card">
            <div class="wk-card-head">
                <div><h2>Kelas Tanggung Jawab</h2><p>Kelas yang ditetapkan oleh administrator.</p></div>
            </div>
            <div class="wk-class-list">
                @forelse ($kelas as $item)
                    <span class="wk-class-chip">
                        <i class="fa fa-school"></i>
                        {{ trim(($item->tingkat ?? '').' '.($item->nama_kelas ?? '').' '.($item->jurusan ?? '')) }}
                    </span>
                @empty
                    <span class="wk-muted">Belum ada kelas.</span>
                @endforelse
            </div>
        </section>

        <div class="wk-grid-two">
            <section class="wk-card">
                <div class="wk-card-head">
                    <div><h2>Siswa Terbaru</h2><p>Lima siswa terakhir pada kelas Anda.</p></div>
                    <a href="{{ route('wali_kelas.siswa.index') }}">Lihat semua</a>
                </div>
                <div class="wk-list">
                    @forelse ($siswaTerbaru as $item)
                        <a href="{{ route('wali_kelas.siswa.show', $item->id_siswa) }}" class="wk-list-item">
                            <span class="wk-list-icon"><i class="fa fa-user-graduate"></i></span>
                            <span class="wk-list-content">
                                <strong>{{ $item->nama_siswa }}</strong>
                                <small>{{ trim(($item->kelas->tingkat ?? '').' '.($item->kelas->nama_kelas ?? '').' '.($item->kelas->jurusan ?? '')) }}</small>
                            </span>
                            <i class="fa fa-chevron-right wk-list-arrow"></i>
                        </a>
                    @empty
                        <div class="wk-empty-small">Belum ada data siswa.</div>
                    @endforelse
                </div>
            </section>

            <section class="wk-card">
                <div class="wk-card-head">
                    <div><h2>Konseling Terbaru</h2><p>Lima aktivitas terbaru pada kelas Anda.</p></div>
                    <a href="{{ route('wali_kelas.monitoring') }}">Lihat semua</a>
                </div>
                <div class="wk-list">
                    @forelse ($konselingTerbaru as $item)
                        <div class="wk-list-item">
                            <span class="wk-list-icon wk-list-icon-blue"><i class="fa fa-comments"></i></span>
                            <span class="wk-list-content">
                                <strong>{{ $item->siswa->nama_siswa ?? '-' }}</strong>
                                <small>{{ $item->kategori->nama_pelanggaran ?? '-' }} · {{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') }}</small>
                            </span>
                            <span class="wk-status wk-status-{{ $item->status_kasus === 'selesai' ? 'success' : 'process' }}">
                                {{ ucfirst($item->status_kasus ?? '-') }}
                            </span>
                        </div>
                    @empty
                        <div class="wk-empty-small">Belum ada data konseling.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

@endsection
