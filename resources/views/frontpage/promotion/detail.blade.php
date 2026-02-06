@extends('layouts.base-frontpage')
@section('title', 'Detail Promotion')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-2 position-relative z-1 round-20"
    style="margin: 0 20px; padding: 100px 0 253px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-promotion.jpg') }}')">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">Promotion Details</span>
            </h2>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Promotion Details Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <div class="blog-desc">
                <div class="single-img mb-30 position-relative round-20">
                    <img src="{{ $promotion->getImage() }}" alt="{{ $promotion->title }}" class="round-20">
                </div>
                <div class="single-para">
                    <h1 class="fw-extrabold">{{ $promotion->title }}</h1>
                    {!! $promotion->subtitle !!}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Promotion Details Section End -->
@endsection
