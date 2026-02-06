@extends('layouts.base-frontpage')
@section('title', 'Doctor Details')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-1 position-relative z-1 round-20"
    style="margin: 0 20px; padding: 100px 0 150px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-dr-detail.jpg') }}')">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">Doctor Detail</span>
            </h2>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Doctor Details Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-4 pe-xxl-5">
            <aside class="sidebar me-xxl-5">
                <div class="sidebar-widget style-three single-doctor-widget round-20">
                    <div class="doctor-card style-four round-20">
                        <div class="doctor-img position-relative  mb-32">
                            <img src="{{ $doctor->getImage() }}" alt="{{ $doctor->full_name }}" class="w-100">
                        </div>
                        <div class="doctor-info">
                            <h3 class="fs-24 fw-extrabold mb-6">
                                <a href="{{ route('frontpage.detailDoctor', $doctor->slug) }}" class="text-title hover-text-primary">{{ $doctor->full_name }}</a>
                            </h3>
                            <span>{{ $doctor->specialty->name_id }}</span>
                        </div>
                    </div>
                </div>
                {{-- <div class="sidebar-widget single-doctor-info-widget round-20">
                    <h3 class="sidebar-widget-title fs-24 fw-extrabold text-title mb-18">Personal Information</h3>
                    <ul class="contact-info list-unstyled">
                        <li class="position-relative"><img src="{{ asset('assets/frontpage/img/icons/phone-black-4.svg') }}" alt="Icon"><a href="tel:968547856254" class="text-para hover-text-primary">+968 547856 254</a></li>
                        <li class="position-relative"><img src="{{ asset('assets/frontpage/img/icons/mail-black-4.svg') }}" alt="Icon"><a href="mailto:contact@demetrius.com" class="text-para hover-text-primary">contact@demetrius.com</a></li>
                        <li class="position-relative"><img src="{{ asset('assets/frontpage/img/icons/pin-black-4.svg') }}" alt="Icon">Ribon Building, Walse street, Canada</li>
                    </ul>
                    <ul class="social-profile style-three list-unstyled mb-0">
                        <li><a href="https://www.facebook.com/" target="_blank" class="d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i class="ri-facebook-fill"></i></a></li>
                        <li><a href="https://x.com/?lang=en" target="_blank" class="d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i class="ri-twitter-x-line"></i></a></li>
                        <li><a href="https://www.instagram.com/" target="_blank" class="d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i class="ri-instagram-fill"></i></a></li>
                        <li><a href="https://www.linkedin.com/" target="_blank" class="d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i class="ri-linkedin-fill"></i></a></li>
                    </ul>
                </div> --}}
            </aside>
        </div>
        <div class="col-xl-8 ps-xxl-0">
            <div class="ms-xxl-n4">
                <div class="doctor-desc">
                    {!! $doctor->profile_detail !!}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Doctor Details Section End -->
@endsection
