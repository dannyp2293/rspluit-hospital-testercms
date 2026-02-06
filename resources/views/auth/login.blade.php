@extends('layouts.base-frontpage')
@section('title', 'Login')
@section('content')
    <!-- Account Section Start -->
    <div class="account-wrap position-relative z-1 pt-120 pb-90">
        <div class="container style-one">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <div class="account-box round-20 mb-30">
                        <h4 class="fs-20 fw-extrabold text-title mb-20">Log In To Your Account</h4>
                        <form action="{{ route('login') }}" class="form-wrapper" method="POST">
                            @csrf
                            <div class="form-group mb-20">
                                <input type="text" name="login" id="login"
                                    class="w-100 ht-60 bg-ash round-10 text-para border-0 @error('login') is-invalid @enderror"
                                    placeholder="Email atau Username" value="{{ old('login') }}">

                                @error('login')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group mb-20 position-relative">
                                <input type="password" name="password" id="pwd"
                                    class="w-100 ht-60 bg-ash round-10 text-para border-0 @error('password') is-invalid @enderror"
                                    placeholder="Password">
                                <button type="button" id="togglePassword" class="position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none;">
                                    <i id="eye-icon" class="ri-eye-fill"></i>
                                </button>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

                            <button type="submit"
                                class="btn style-two w-100 d-block font-secondary fw-bold position-relative z-1 round-10">
                                <span>Login
                                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                        class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                    class="transition icon-right">
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    </div>
    <!-- Account Section End -->
@endsection

@push('script-js')
<script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}"></script>
<script>
    grecaptcha.ready(function() {
        grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY') }}', { action: 'login' }).then(function(token) {
            document.getElementById('g-recaptcha-response').value = token;
        });
    });

    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordField = document.getElementById('pwd');
        const eyeIcon = document.getElementById('eye-icon');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            eyeIcon.classList.remove('ri-eye-fill');
            eyeIcon.classList.add('ri-eye-off-fill');
        } else {
            passwordField.type = 'password';
            eyeIcon.classList.remove('ri-eye-off-fill');
            eyeIcon.classList.add('ri-eye-fill');
        }
    });
</script>
@endpush
