@extends('layouts.base-frontpage')
@section('title', 'Not Found Page')
@section('content')
    <!-- Error Section Start -->
    <div class="error-wrap ptb-120">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-10 offset-xl-1 ps-xl-0 text-center">
                    <img src="{{ asset('assets/frontpage/img/404.png') }}" alt="404 Not Found" class="mx-auto d-block mb-40">
                    <h3 class="fs-24 fw-extrabold text-title mt-5 mb-40">Oops! Halaman yang Anda cari tidak ditemukan</h3>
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
