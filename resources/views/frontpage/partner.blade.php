@extends('layouts.base-frontpage')
@section('title', 'Partners')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-2 position-relative z-1 round-20"
    style="margin: 0 20px; padding: 225px 0; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-insurance.jpg') }}');
           background-position: left top;
           background-size: 100% auto;
           background-repeat: no-repeat;">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            {{-- <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">
                    @lang('messages.billing_insurance')
                </span>
            </h2> --}}
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-8 offset-xl-2 col-md-10 offset-md-1">
            <div class="text-center mb-40">
                <h6 class="section-subtitle fw-medium font-primary d-inline-block text_secondary position-relative mb-15" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="200">INSURANCE</h6>
                <h2 class="section-title title-anim fw-black text-title mb-20" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="300">Our Accepted Insurance</h2>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        @foreach ($partners as $partner)
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3">
                <div class="partner-card">
                    <img src="{{ $partner->getImage() }}" alt="{{ $partner->partner_name }}">
                    <div class="partner-name">{{ $partner->partner_name }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
