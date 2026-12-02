@extends('layouts.app')
@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">
    <div id="swPage">
        <div class="sw-breadcrumb"><span class="sw-bc-home"><i class="fa fa-home"></i></span><a
                href="{{ route('guru_bk.dashboard') }}" class="sw-bc-text">Dashboard</a><span class="sw-bc-sep">›</span><span
                class="sw-bc-text">Tindak Lanjut</span></div>
        <div class="sw-head">
            <h1>Tindak Lanjut</h1><button type="button" class="sw-btn-teal" data-bs-toggle="modal"
                data-bs-target="#modalTambahTindakLanjut"><i class="fa fa-plus"></i> Tambah</button>
        </div>
        @include('bk.tindak_lanjut.partials.alerts')
        <div class="sw-info-card">
            <div class="sw-info-icon"><i class="fa fa-clipboard-check"></i></div>
            <div class="sw-info-body">
                <h3>Info</h3>
                <div class="sw-info-stats">
                    <div class="sw-stat"><i class="fa fa-check-circle sw-ic-check"></i><span>Guru BK dapat memantau tindak
                            lanjut konseling siswa.</span></div>
                    <div class="sw-stat"><i class="fa fa-exclamation-circle sw-ic-warn"></i><span>Pastikan tindakan, hasil
                            monitoring, dan status sudah benar.</span></div>
                </div>
            </div>
        </div>
        @include('bk.tindak_lanjut.partials.filters')
        @include('bk.tindak_lanjut.partials.table')
    </div>
    @include('bk.tindak_lanjut.partials.modals.create')
    @include('bk.tindak_lanjut.partials.modals.edit')
    @include('bk.tindak_lanjut.partials.modals.detail')
@endsection
@push('scripts')
    <script>
        window.tindakLanjutIndexConfig = {
            dataUrl: @json(url()->current()),
            updateUrl: @json(url('/guru-bk/tindak-lanjut/update')),
            openModal: @json(request('open')),
            selectedKonseling: @json(request('id_konseling')),
            oldModal: @json(old('_modal')),
            oldEdit: {
                id: @json(old('id_tindak_lanjut')),
                konseling: @json(old('id_konseling')),
                tanggal: @json(old('tanggal_monitoring')),
                status: @json(old('status')),
                tindakan: @json(old('tindakan')),
                hasil: @json(old('hasil_monitoring'))
            }
        };
    </script>
    <script
        src="{{ asset('assets/js/bk-tindak-lanjut-index.js') }}?v={{ filemtime(public_path('assets/js/bk-tindak-lanjut-index.js')) }}">
    </script>
@endpush
