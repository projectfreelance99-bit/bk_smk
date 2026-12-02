@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">

    <div id="swPage">
        <div class="sw-breadcrumb">
            <span class="sw-bc-home"><i class="fa fa-home"></i></span>
            <a href="{{ route('guru_bk.dashboard') }}" class="sw-bc-text">Dashboard</a>
            <span class="sw-bc-sep">›</span>
            <span class="sw-bc-text">Daftar Siswa</span>
        </div>

        <div class="sw-head">
            <h1>Daftar Siswa</h1>
            <button type="button" class="sw-btn-teal" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                <i class="fa fa-plus"></i> Tambah
            </button>
        </div>

        @include('bk.siswa.partials.alerts')

        <div class="sw-info-card">
            <div class="sw-info-icon"><i class="fa fa-info"></i></div>
            <div class="sw-info-body">
                <h3>Info</h3>
                <div class="sw-info-stats">
                    <div class="sw-stat"><i class="fa fa-check-circle sw-ic-check"></i><span>Data siswa ditampilkan
                            berdasarkan data yang sudah tersimpan.</span></div>
                    <div class="sw-stat"><i class="fa fa-exclamation-circle sw-ic-warn"></i><span>Pastikan nama, kelas,
                            jenis kelamin, dan nomor orang tua sudah benar.</span></div>
                </div>
            </div>
        </div>

        @include('bk.siswa.partials.filters')
        @include('bk.siswa.partials.table')
    </div>

    @include('bk.siswa.partials.modals.create')
    @include('bk.siswa.partials.modals.edit')
    @include('bk.siswa.partials.modals.detail')
@endsection

@push('scripts')
    <script>
        window.siswaIndexConfig = {
            dataUrl: @json(url()->current()),
            updateUrl: @json(url('/guru-bk/siswa/update')),
            oldModal: @json(old('_modal')),
            oldEdit: {
                id: @json(old('id_siswa')),
                nama: @json(old('nama_siswa')),
                kelas: @json(old('id_kelas')),
                jk: @json(old('jenis_kelamin')),
                no: @json(old('no_ortu'))
            }
        };
    </script>
    <script src="{{ asset('assets/js/bk-siswa-index.js') }}?v={{ filemtime(public_path('assets/js/bk-siswa-index.js')) }}">
    </script>
@endpush
