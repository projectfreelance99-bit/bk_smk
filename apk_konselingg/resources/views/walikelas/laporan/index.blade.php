@extends('layouts.app')

@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-laporan.css') }}?v={{ filemtime(public_path('assets/css/bk-laporan.css')) }}">

    <div id="laporanPage">
        @include('walikelas.laporan.partials.header')
        @include('guru_bk.laporan.partials.summary')
        @include('walikelas.laporan.partials.filters')
        @include('guru_bk.laporan.partials.table')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/bk-laporan.js') }}?v={{ filemtime(public_path('assets/js/bk-laporan.js')) }}"></script>
@endpush
