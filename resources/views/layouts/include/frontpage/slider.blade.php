<div class="bg-ash">
    <div class="hero-area style-one position-relative">
        <div class="hero-slider-one swiper">
            <div class="swiper-wrapper">
                @foreach ($sliders as $slider)
                    <div class="swiper-slide">
                        <div class="hero-slide-item position-relative d-flex flex-column justify-content-center text-white">

                            {{-- Background --}}
                            <div class="hero-bg position-absolute top-0 start-0 w-100 h-100"
                                 style="--bg-desktop: url('{{ $slider->getImage() }}'); --bg-mobile:  url('{{ $slider->getMobileImage() }}');">
                            </div>

                            {{-- Content --}}
                            <div class="container position-relative z-1">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="hero-content">
                                            <h1 class="fw-black title-anim text-title" data-aos="fade-up"
                                            data-aos-duration="1100" data-aos-delay="300">{{ $slider->title }}</h1>

                                            <p class="fs-xxl-20 text-title" data-aos="fade-up" data-aos-duration="1100"
                                                data-aos-delay="450"; style="pointer-events: none;">{{ $slider->subtitle }}</p>

                                            {{-- <div class="mt-4" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="600">
                                                <a href="{{ route('frontpage.scheduleDoctor') }}" class="btn btn-primary me-2 mb-2">
                                                    <i class="ri-stethoscope-line"></i> Jadwal Dokter
                                                </a>
                                                <a href="{{ route('frontpage.askDoctor') }}" class="btn btn-light mb-2">
                                                    <i class="ri-question-answer-line"></i> Tanya Dokter
                                                </a>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- View More Button in Bottom Right --}}
                            @if ($slider->url_link)
                                <div class="view-more-btn position-absolute end-0 bottom-0 p-4 z-1">
                                    <a href="{{ $slider->url_link }}" class="btn btn-light btn-sm px-4 rounded-pill" target="_blank">
                                        View More
                                    </a>
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Navigation Buttons --}}
            <div class="slider-btn style-two">
                <button class="prev-btn hero-prev d-flex align-items-center justify-content-center border-0 transition">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button class="next-btn hero-next d-flex align-items-center justify-content-center border-0 transition">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>
    </div>
</div>
