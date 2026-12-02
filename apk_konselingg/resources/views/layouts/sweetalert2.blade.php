<script>
    window.sibkSweetAlertConfig = {
        success: @json(session('success')),
        error: @json(session('error')),
        loginSuccess: @json(session('login_success')),
        logoutSuccess: @json(session('logout_success')),
        validationError: @json(($sweetAlertValidation ?? false) && $errors->any() ? $errors->first() : null),
        logoutUrl: @json(route('logout'))
    };
</script>
<script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/sibk-sweetalert2.js') }}?v={{ filemtime(public_path('assets/js/sibk-sweetalert2.js')) }}"></script>
