@extends('layouts.base-frontpage')
@section('title', 'Detail Service Center')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash d-none d-lg-block">
    <div class="breadcrumb-wrap bg-f bg-2 position-relative z-1 round-20"
    style="margin: 0 20px; padding: 100px 0 253px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-service-center.jpg') }}')">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">Service Center</span>
            </h2>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Blog Details Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-4">
            <div class="blog-desc">
                <div class="single-img mb-30 position-relative round-20">
                    <img src="{{ $serviceCenter->getImage() }}" alt="{{ $serviceCenter->name }}" class="round-20">
                </div>
                {{-- <div class="single-para">
                    <h1 class="fw-extrabold">{{ $serviceCenter->name }}</h1>
                    <p>{{ $serviceCenter->notes }}</p>
                </div> --}}
            </div>
        </div>
        <div class="col-xl-8">
            {!! $serviceCenter->notes !!}
        </div>
    </div>
</div>
<!-- Blog Details Section End -->
@endsection
