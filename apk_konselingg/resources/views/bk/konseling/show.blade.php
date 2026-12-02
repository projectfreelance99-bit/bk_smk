@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">

    @php
        $kelas =
            $konseling->siswa && $konseling->siswa->kelas
                ? trim(
                    ($konseling->siswa->kelas->tingkat ?? '') .
                        ' ' .
                        ($konseling->siswa->kelas->nama_kelas ?? '') .
                        ' ' .
                        ($konseling->siswa->kelas->jurusan ?? ''),
                )
                : '-';
    @endphp

    <div id="swFormPage">
        @include('bk.konseling.partials.breadcrumb', ['current' => 'Detail Konseling'])

        <div class="sw-head sw-head-actions">
            <div>
                <h1>Detail Konseling</h1>
                <p>Informasi lengkap konseling siswa.</p>
            </div>
            <a href="{{ route('guru_bk.konseling.edit', $konseling->id_konseling) }}" class="sw-btn-teal">
                <i class="fa fa-edit"></i> Ubah
            </a>
        </div>

        <div class="sw-detail-card">
            <div class="sw-card-header">
                <i class="fa fa-user-graduate"></i>
                <div>
                    <h2>{{ $konseling->siswa->nama_siswa ?? '-' }}</h2>
                    <span>{{ $kelas }}</span>
                </div>
                <span
                    class="sw-detail-status {{ strtolower($konseling->status_kasus ?? '') === 'selesai' ? 'is-finished' : 'is-process' }}">
                    {{ ucfirst($konseling->status_kasus ?? '-') }}
                </span>
            </div>

            <div class="sw-detail-grid">
                <div class="sw-detail-item"><span>Tanggal
                        Konseling</span><strong>{{ \Illuminate\Support\Carbon::parse($konseling->tanggal)->format('d/m/Y') }}</strong>
                </div>
                <div class="sw-detail-item"><span>Guru
                        BK</span><strong>{{ $konseling->guruBk->nama ?? ($konseling->guruBk->username ?? '-') }}</strong>
                </div>
                <div class="sw-detail-item"><span>Jenis
                        Pelanggaran</span><strong>{{ $konseling->kategori->nama_pelanggaran ?? '-' }}</strong></div>
                <div class="sw-detail-item"><span>Point Pelanggaran</span><strong>{{ $konseling->kategori->poin ?? 0 }}
                        Point</strong></div>
                <div class="sw-detail-item"><span>No. WhatsApp Orang
                        Tua</span><strong>{{ $konseling->siswa->no_ortu ?? '-' }}</strong></div>
                <div class="sw-detail-item sw-detail-full"><span>Hasil
                        Konseling</span><strong>{{ $konseling->hasil_konseling ?: 'Belum ada hasil konseling.' }}</strong>
                </div>
            </div>

            <div class="sw-card-footer">
                <a href="{{ route('guru_bk.konseling.index') }}" class="sw-btn-ghost">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('guru_bk.tindak_lanjut.create', ['id_konseling' => $konseling->id_konseling]) }}"
                    class="sw-btn-teal">
                    <i class="fa fa-tasks"></i> Tambah Tindak Lanjut
                </a>
            </div>
        </div>
    </div>
@endsection
