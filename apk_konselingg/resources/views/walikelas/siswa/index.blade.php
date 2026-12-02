@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/wali-kelas.css') }}?v={{ filemtime(public_path('assets/css/wali-kelas.css')) }}">

    <div class="wk-page">
        <div class="wk-breadcrumb">
            <a href="{{ route('wali_kelas.dashboard') }}"><i class="fa fa-home"></i> Dashboard</a>
            <i class="fa fa-chevron-right"></i><span>Data Siswa Kelas</span>
        </div>

        <header class="wk-page-head">
            <div><h1>Data Siswa Kelas</h1><p>Daftar siswa dari seluruh kelas yang menjadi tanggung jawab Anda.</p></div>
            <span class="wk-count"><i class="fa fa-users"></i> {{ $siswa->count() }} Siswa</span>
        </header>

        @if ($kelas->isEmpty())
            <div class="wk-alert wk-alert-warning">
                <i class="fa fa-exclamation-triangle"></i>
                <div><strong>Kelas belum ditetapkan</strong><span>Hubungi administrator untuk penetapan wali kelas.</span></div>
            </div>
        @endif

        <section class="wk-card">
            <div class="wk-card-head">
                <div><h2>Daftar Siswa</h2><p>Gunakan pencarian untuk menemukan data siswa.</p></div>
            </div>
            <div class="wk-table-wrap">
                <table class="wk-table wk-data-table sibk-card-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>No. WhatsApp Orang Tua</th>
                            <th>Konseling</th>
                            <th>Pelanggaran</th>
                            <th>Total Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong class="wk-student-name">{{ $item->nama_siswa }}</strong></td>
                                <td><span class="wk-class-badge">{{ trim(($item->kelas->tingkat ?? '').' '.($item->kelas->nama_kelas ?? '').' '.($item->kelas->jurusan ?? '')) }}</span></td>
                                <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td><span class="wk-phone"><i class="fab fa-whatsapp"></i> {{ $item->no_ortu }}</span></td>
                                <td>{{ number_format($item->konseling_count) }}</td>
                                <td>{{ number_format($item->pelanggaran_count) }}</td>
                                <td><span class="wk-point">{{ number_format($item->total_skor ?? 0) }} Poin</span></td>
                                <td>
                                    <a href="{{ route('wali_kelas.siswa.show', $item->id_siswa) }}" class="wk-icon-btn" title="Detail siswa" aria-label="Detail {{ $item->nama_siswa }}">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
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
