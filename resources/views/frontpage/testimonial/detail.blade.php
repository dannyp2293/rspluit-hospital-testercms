@extends('layouts.base-frontpage')
@section('title', 'Doctor Details')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-1 position-relative z-1 round-20"
            style="margin: 0 20px; padding: 100px 0 150px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-testimonial.jpg') }}');
            background-position: left top;
            background-size: 100% auto;">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            {{-- <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">Testimonial Detail</span>
            </h2> --}}
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Doctor Details Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-4 pe-xxl-5 mb-4 mb-xl-0">
            <aside class="sidebar me-xxl-5">
                <div class="sidebar-widget style-three single-doctor-widget round-20">
                    <div class="doctor-card style-four round-20">
                        <div class="doctor-img position-relative  mb-32">
                            <img src="{{ $testimonial->getImage() }}" alt="{{ $testimonial->patient_name }}" class="w-100">
                        </div>
                        <div class="doctor-info">
                            <h3 class="fs-24 fw-extrabold mb-6">
                                <a href="{{ route('frontpage.detailTestimonial', $testimonial->slug) }}" class="text-title hover-text-primary">{{ $testimonial->patient_name }}</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
        <div class="col-xl-8 ps-xxl-0 mt-4 mt-xl-0">
            <div class="ms-xxl-n4">
                <div class="doctor-desc">
                    {!! $testimonial->patient_comment !!}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Doctor Details Section End -->
@endsection
