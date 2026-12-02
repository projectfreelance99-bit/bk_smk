@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">

    <div id="swFormPage">
        @include('bk.konseling.partials.breadcrumb', ['current' => 'Tambah Konseling'])

        <div class="sw-head">
            <div>
                <h1>Tambah Data Konseling</h1>
                <p>Catat proses konseling siswa dan kirim pemberitahuan kepada orang tua.</p>
            </div>
        </div>

        @include('bk.konseling.partials.alerts')
        @include('bk.konseling.partials.validation-summary')

        <form action="{{ route('guru_bk.konseling.store') }}" method="POST" class="sw-form-card">
            @csrf
            <div class="sw-card-header">
                <i class="fa fa-comments"></i>
                <div>
                    <h2>Form Konseling</h2>
                    <span>Kolom bertanda * wajib diisi.</span>
                </div>
            </div>

            <div class="sw-card-body">
                @include('bk.konseling.partials.form-fields', [
                    'konseling' => null,
                    'showWhatsappTemplate' => true,
                ])
            </div>

            <div class="sw-card-footer">
                <a href="{{ route('guru_bk.konseling.index') }}" class="sw-btn-ghost">Batal</a>
                <button type="submit" class="sw-btn-teal"><i class="fa fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/plugin/select2/select2.full.min.js') }}"></script>
    <script
        src="{{ asset('assets/js/bk-konseling-form.js') }}?v={{ filemtime(public_path('assets/js/bk-konseling-form.js')) }}">
    </script>
@endpush
