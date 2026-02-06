@extends('layouts.base-frontpage')
@section('title', 'Server Error')
@section('content')
<!-- Error Section Start -->
<div class="error-wrap ptb-120">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-10 offset-xl-1 ps-xl-0 text-center">
                <img src="{{ asset('assets/frontpage/img/500.png') }}" alt="500 Server Error" class="mx-auto d-block mb-40">
                <h3 class="fs-24 fw-extrabold text-title mt-5 mb-40">Maaf, terjadi kesalahan pada server kami.</h3>
                <p class="mb-30">Silakan coba lagi nanti atau kembali ke halaman utama.</p>
                <a href="{{ url('/') }}" class="btn style-two font-secondary fw-semibold position-relative z-1 round-10">
                    <span>Back To Home
                        <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-left">
                    </span>
                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Error Section End -->
@endsection
