@extends('layouts.app')
@section('content')
    <link rel="stylesheet"
        href="{{ asset('assets/css/bk-template-whatsapp.css') }}?v={{ filemtime(public_path('assets/css/bk-template-whatsapp.css')) }}">
    <div id="templateWaPage">
        @include('bk.template_whatsapp.partials.header')
        @include('bk.template_whatsapp.partials.alerts')
        @include('bk.template_whatsapp.partials.variables')
        @include('bk.template_whatsapp.partials.cards')
    </div>
    @include('bk.template_whatsapp.partials.modals.create')
    @include('bk.template_whatsapp.partials.modals.edit')
@endsection
@push('scripts')
    <script>
        window.templateWhatsappConfig = {
            templates: @json($templates->keyBy('id_template')),
            defaultTemplate: @json(\App\Services\WhatsAppService::DEFAULT_TEMPLATE),
            updateUrl: @json(url('/guru-bk/template-whatsapp')),
            oldModal: @json(old('_modal')),
            oldEdit: {
                id_template: @json(old('id_template')),
                nama_template: @json(old('nama_template')),
                isi_pesan: @json(old('isi_pesan')),
                is_default: @json(old('is_default'))
            }
        };
    </script>
    <script
        src="{{ asset('assets/js/bk-template-whatsapp.js') }}?v={{ filemtime(public_path('assets/js/bk-template-whatsapp.js')) }}">
    </script>
@endpush
