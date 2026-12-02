@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-konseling.css') }}?v={{ filemtime(public_path('assets/css/bk-konseling.css')) }}">

    <div id="swFormPage">
        @include('bk.konseling.partials.breadcrumb', ['current' => 'Ubah Konseling'])

        <div class="sw-head">
            <div>
                <h1>Ubah Data Konseling</h1>
                <p>Perbarui informasi konseling siswa yang dipilih.</p>
            </div>
        </div>

        @include('bk.konseling.partials.alerts')
        @include('bk.konseling.partials.validation-summary')

        <form action="{{ route('guru_bk.konseling.update', $konseling->id_konseling) }}" method="POST" class="sw-form-card">
            @csrf
            @method('PUT')

            <div class="sw-card-header">
                <i class="fa fa-edit"></i>
                <div>
                    <h2>Form Perubahan</h2>
                    <span>Kolom bertanda * wajib diisi.</span>
                </div>
            </div>

            <div class="sw-card-body">
                @include('bk.konseling.partials.form-fields', [
                    'konseling' => $konseling,
                    'showWhatsappTemplate' => false,
                ])
            </div>

            <div class="sw-card-footer">
                <a href="{{ route('guru_bk.konseling.index') }}" class="sw-btn-ghost">Batal</a>
                <button type="submit" class="sw-btn-teal"><i class="fa fa-save"></i> Simpan Perubahan</button>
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
