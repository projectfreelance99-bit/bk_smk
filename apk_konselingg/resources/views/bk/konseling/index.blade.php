@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">

    <div id="swPage">
        <div class="sw-breadcrumb">
            <span class="sw-bc-home"><i class="fa fa-home"></i></span>
            <a href="{{ route('guru_bk.dashboard') }}" class="sw-bc-text">Dashboard</a>
            <span class="sw-bc-sep">›</span>
            <span class="sw-bc-text">Konseling Siswa</span>
        </div>

        <div class="sw-head">
            <h1>Konseling Siswa</h1>
            <button type="button" class="sw-btn-teal" data-bs-toggle="modal" data-bs-target="#modalTambahKonseling">
                <i class="fa fa-plus"></i> Tambah
            </button>
        </div>

        @include('bk.konseling.partials.alerts')

        <div class="sw-info-card">
            <div class="sw-info-icon"><i class="fa fa-comments"></i></div>
            <div class="sw-info-body">
                <h3>Info</h3>
                <div class="sw-info-stats">
                    <div class="sw-stat">
                        <i class="fa fa-check-circle sw-ic-check"></i>
                        <span>Guru BK dapat mengelola data konseling siswa.</span>
                    </div>
                    <div class="sw-stat">
                        <i class="fa fa-exclamation-circle sw-ic-warn"></i>
                        <span>Pastikan data siswa, jenis pelanggaran, dan status sudah benar.</span>
                    </div>
                </div>
            </div>
        </div>

        @include('bk.konseling.partials.filters')
        @include('bk.konseling.partials.table')
    </div>

    @include('bk.konseling.partials.whatsapp-modal')
    @include('bk.konseling.partials.modals.create')
    @include('bk.konseling.partials.modals.edit')
    @include('bk.konseling.partials.modals.detail')
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/plugin/select2/select2.full.min.js') }}"></script>
    <script>
        window.konselingIndexConfig = {
            dataUrl: @json(url()->current()),
            whatsappUrl: @json(url('/guru-bk/konseling')),
            updateUrl: @json(url('/guru-bk/konseling/update')),
            whatsappTemplates: @json(($whatsappTemplates ?? collect())->pluck('isi_pesan', 'id_template')),
            whatsappSystemTemplate: @json(\App\Services\WhatsAppService::DEFAULT_TEMPLATE),
            oldModal: @json(old('_modal')),
            oldEdit: {
                id: @json(old('id_konseling')),
                siswa: @json(old('id_siswa')),
                kategori: @json(old('id_kategori')),
                tanggal: @json(old('tanggal')),
                status: @json(old('status_kasus')),
                hasil: @json(old('hasil_konseling'))
            }
        };
    </script>
    <script
        src="{{ asset('assets/js/bk-konseling-index.js') }}?v={{ filemtime(public_path('assets/js/bk-konseling-index.js')) }}">
    </script>
@endpush
