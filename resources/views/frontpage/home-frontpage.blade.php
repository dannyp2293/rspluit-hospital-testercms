@extends('layouts.base-frontpage')
@section('title', 'Home')
@push('style-css')
    <style>
        .view-more-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
        }

        .swiper-slide {
            transition: transform 1.2s ease-in-out, opacity 1.2s ease-in-out;
        }
    </style>
@endpush
@section('content')
    <!-- Hero Section Start -->
    @include('layouts.include.frontpage.slider')
    <!-- Hero Section End -->
    <!-- Advanced Centers Section Start -->
    <div class="container-xxl style-one ptb-60">
        <div class="row align-items-center mb-25">
            <div class="col-md-8 mb-sm-10">
                <h2 class="section-title fw-black text-title me-xxl-5 my-0">@lang('messages.pluit_advanced_centers')</h2>
            </div>
            <div class="col-md-4">
                <div class="slider-btn style-one d-flex flex-wrap align-items-center justify-content-md-end"
                    data-aos="fade-up" data-aos-duration="1100" data-aos-delay="380">
                    {{-- <a href="{{ url('/about') }}"
                        class="tb-btn style-one font-secondary fw-bold position-relative text-white border-0 z-1 round-10 transition"
                        style="padding:10px 10px">
                        See All Centers
                        <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon">
                    </a> --}}
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="200">
            @foreach ($serviceCenters as $serviceCenter)
                <div class="col-6 col-md-3 mb-4 d-flex justify-content-center">
                    <a href="{{ route('frontpage.detailServiceCenter', $serviceCenter->slug) }}">
                        <img src="{{ $serviceCenter->getImage() }}" alt="{{ $serviceCenter->name }}" class="img-thumbnail"
                            style="width: 100%; max-width: 400px; height: auto;">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Advanced Centers Section End -->
    <!-- Testimonial Section Start -->
    <section class="testimonial-section">
        <div class="testimonial-overlay" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="200">
            <h2 class="section-title title-style" style="margin-bottom: 10px;">@lang('messages.our_satisfied_patients')</h2>
            <div class="swiper-pagination"></div>
            <div class="swiper testimonial-swiper">
                <div class="swiper-wrapper">
                    @foreach ($testimonials as $testimonial)
                    <div class="swiper-slide testimonial-card">
                        <div class="testimonial-wrapper">
                            <!-- KIRI: Gambar + Nama + Diagnosa -->
                            <div class="testimonial-left">
                                <img class="testimonial-img" src="{{ $testimonial->getImage() }}" alt="{{ $testimonial->patient_name }}">
                                <h3 class="testimonial-name">{{ $testimonial->patient_name }}</h3>
                                <a href="{{ route('frontpage.detailTestimonial', $testimonial->slug) }}" class="read-more">Read More</a>
                            </div>

                            <!-- KANAN: Komentar + Read More -->
                            <div class="testimonial-right">
                                <div class="testimonial-text">{!! $testimonial->patient_comment !!}</div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Section End -->

    <!-- Featured Hospital Section Start -->
    <div class="container-xxl style-one ptb-120">
        <div class="row align-items-center mb-25">
            <div class="col-md-8 mb-sm-10">
                <h2 class="section-title fw-black text-title mb-15 me-xxl-5 aos-init" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="300">@lang('messages.our_latest_promo')</h2>
            </div>
            <div class="col-md-4">
                <div class="slider-btn style-one d-flex flex-wrap align-items-center justify-content-md-end"
                    data-aos="fade-up" data-aos-duration="1100" data-aos-delay="380">
                    <button
                        class="prev-btn hospital-prev border-0 me-2 d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i
                            class="ri-arrow-left-s-line"></i></button>
                    <button
                        class="next-btn hospital-next border-0 ms-2 d-flex flex-column align-items-center justify-content-center rounded-circle transition"><i
                            class="ri-arrow-right-s-line"></i></button>
                </div>
            </div>
        </div>
        <div class="hospital-slider-one swiper" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="200">
            <div class="swiper-wrapper">
                @foreach ($promotions as $promo)
                    <div class="swiper-slide">
                        <div class="hospital-card style-one round-20 mb-30 transition">
                            <div class="hospital-img position-relative round-10">
                                <img src="{{ $promo->getImage() }}" alt="{{ $promo->title }}"
                                    class="round-10">
                            </div>
                            <div class="hospital-info">
                                <h3 class="fs-24 fw-extrabold mb-18">
                                    <a href="{{ route('frontpage.detailPromotion', $promo->slug) }}" target="_blank"
                                        class="text-title hover-text-primary link-hover-primary transition">
                                        {{ $promo->title }}
                                    </a>
                                </h3>
                                <div class="hospital-action-btn position-relative d-flex flex-wrap align-items-center justify-content-between">
                                    <a href="{{ route('frontpage.detailPromotion', $promo->slug) }}"
                                        class="btn style-three font-secondary fw-semibold position-relative z-1 round-10 mb-2"
                                        target="_blank">
                                        <span>
                                            Lihat Promo
                                            <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}"
                                                alt="Icon" class="transition icon-left">
                                        </span>
                                        <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}"
                                            alt="Icon" class="transition icon-right">
                                    </a>
                                    <span class="position-relative booking-link fs-xx-14 text-para">
                                        <img src="{{ asset('assets/frontpage/img/icons/stethoscope.svg') }}" alt="Icon"
                                            class="position-absolute start-0">
                                            Berlaku s.d. {{ $promo->getEndDate() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Featured Hospital Section End -->

    <!-- Blog Section Start -->
    <div class="container style-one" style="padding-top: 30px; padding-bottom:30px;">
        <div class="row align-items-center mb-25">
            <div class="col-md-8 mb-sm-10">
                <h2 class="section-title fw-black text-title mb-15 me-xxl-5 aos-init" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="300">@lang('messages.read_our_latest_insights_&_articles')</h2>
            </div>
            <div class="col-md-4">
                <div class="slider-btn style-one d-flex flex-wrap align-items-center justify-content-md-end"
                    data-aos="fade-up" data-aos-duration="1100" data-aos-delay="380">
                    <a href="{{ route('frontpage.listArticle') }}" class="tb-btn style-one font-secondary fw-bold position-relative text-white border-0 z-1 round-10 transition">
                        View All
                        <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon">
                    </a>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach ($articles as $article)
                <div class="col-md-6">
                    <div class="blog-card style-one round-20 mb-30 transition" data-aos="fade-up"
                        data-aos-duration="1100" data-aos-delay="200">
                        <div class="blog-img position-relative img-hover overflow-hidden round-10">
                            <img src="{{ $article->getImage() }}" alt="Blog Image" class="round-10 transition">
                        </div>
                        <div class="blog-info">
                            <a href="{{ route('frontpage.detailArticle', $article->slug) }}"
                                class="blog-date text-center d-flex flex-column align-items-center justify-content-center round-10 fs-14 font-secondary bg_secondary text-white"><span
                                    class="fs-18  fw-bold ">{{ $article->getDate() }}</span>{{ $article->getMonth() }}</a>
                            <h3 class="fs-24 fw-extrabold mb-15"><a
                                    href="{{ route('frontpage.detailArticle', $article->slug) }}"
                                    class="text-title link-hover-primary hover-text-primary">{{ $article->title }}</a>
                            </h3>
                            <a href="{{ route('frontpage.detailArticle', $article->slug) }}"
                                class="btn style-three font-secondary fw-semibold position-relative z-1 round-10">
                                <span>
                                    Read More
                                    <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}"
                                        alt="Icon" class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}"
                                    alt="Icon" class="transition icon-right">
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Blog Section End -->

    <!-- Brand Section Start -->
    <div class="bg-white ptb-120" style="margin-bottom:50px;">
        <div class="container style-one">
            <h3 class="fs-20 fw-semibold text-title text-center mb-55">BERKERJA SAMA DENGAN LEBIH DARI <span
                    class="text_primary">100+</span> PERUSAHAAN DI INDONESIA</h3>
            <div class="brand-slider swiper">
                <div class="swiper-wrapper align-items-center">
                    @foreach ($partners as $partner)
                        <div class="swiper-slide">
                            <div class="brand-logo">
                                <img src="{{ asset($partner->partner_image) }}" alt="{{ $partner->partner_name }}"
                                    class="d-block mx-auto">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Brand Section End -->
@endsection

@push('script-js')
    <script src="{{ asset('assets/frontpage/js/custom-testimonial.js') }}"></script>
    <script type="module">
        // import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.mjs';

        const heroSwiper = new Swiper('.hero-slider-one', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                speed: 1000,
                navigation: {
                    nextEl: '.hero-next',
                    prevEl: '.hero-prev',
                },
                effect: 'creative',
                creativeEffect: {
                    prev: {
                        translate: ['-20%', 0, -1],
                        opacity: 0,
                    },
                    next: {
                        translate: ['100%', 0, 0],
                    },
            },
        });
    </script>
@endpush
