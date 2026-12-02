@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/wali-kelas.css') }}?v={{ filemtime(public_path('assets/css/wali-kelas.css')) }}">

    <div class="wk-page">
        <div class="wk-breadcrumb">
            <a href="{{ route('wali_kelas.dashboard') }}"><i class="fa fa-home"></i> Dashboard</a>
            <i class="fa fa-chevron-right"></i><span>Monitoring Siswa</span>
        </div>

        <header class="wk-page-head">
            <div><h1>Monitoring Siswa</h1><p>Pantau perkembangan konseling siswa dari kelas yang Anda ampu.</p></div>
            <span class="wk-count"><i class="fa fa-eye"></i> {{ $konseling->count() }} Data</span>
        </header>

        @if ($kelas->isEmpty())
            <div class="wk-alert wk-alert-warning">
                <i class="fa fa-exclamation-triangle"></i>
                <div><strong>Kelas belum ditetapkan</strong><span>Hubungi administrator untuk penetapan wali kelas.</span></div>
            </div>
        @endif

        <section class="wk-card">
            <div class="wk-card-head"><div><h2>Riwayat Konseling</h2><p>Data ini hanya berasal dari siswa pada kelas Anda.</p></div></div>
            <div class="wk-table-wrap">
                <table class="wk-table wk-data-table sibk-card-table">
                    <thead>
                        <tr><th>No</th><th>Tanggal</th><th>Nama Siswa</th><th>Kelas</th><th>Jenis Pelanggaran</th><th>Poin</th><th>Guru BK</th><th>Hasil Konseling</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($konseling as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td><strong class="wk-student-name">{{ $item->siswa->nama_siswa ?? '-' }}</strong></td>
                                <td><span class="wk-class-badge">{{ trim(($item->siswa->kelas->tingkat ?? '').' '.($item->siswa->kelas->nama_kelas ?? '').' '.($item->siswa->kelas->jurusan ?? '')) }}</span></td>
                                <td>{{ $item->kategori->nama_pelanggaran ?? '-' }}</td>
                                <td><span class="wk-point">{{ number_format($item->kategori->poin ?? 0) }} Poin</span></td>
                                <td>{{ $item->guruBk->nama ?? '-' }}</td>
                                <td>{{ $item->hasil_konseling ?: 'Belum ada hasil konseling' }}</td>
                                <td><span class="wk-status wk-status-{{ $item->status_kasus === 'selesai' ? 'success' : 'process' }}">{{ ucfirst($item->status_kasus ?? '-') }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/wali-kelas.js') }}?v={{ filemtime(public_path('assets/js/wali-kelas.js')) }}"></script>
@endpush
