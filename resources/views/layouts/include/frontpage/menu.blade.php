<!-- Navbaar Top Start -->
<div class="navbar-top bg-title">
    <div class="container style-one">
        <div class="row align-items-center">
            <div>
                <div class="navbar-top-options d-flex flex-wrap align-items-center justify-content-lg-end justify-content-center">
                    <div class="navbar-option-item position-relative">
                        <div class="language-selector position-relative d-inline-block">
                            <div class="selected-language d-flex align-items-center" id="selected-language">
                                <span class="flag-container rounded-circle">
                                    <img src="{{ Session::get('locale') ? asset('assets/frontpage/img/dashboard/flag').'/'.Session::get('locale').'.png' : asset('assets/frontpage/img/dashboard/flag/en.png') }}" alt="{{ Session::get('locale') ?? 'English' }}" class="rounded-circle">
                                </span>
                                <span class="lang-name fs-14 text-white">{{ Session::get('countryName') ?? 'English' }}</span>
                            </div>
                            <div class="dropdown" id="dropdown">
                                <a href="{{ route('localization.set', 'id') }}">
                                    <div class="dropdown-item" data-lang="en" data-flag="{{ asset('assets/frontpage/img/dashboard/flag/id.png') }}">
                                        <span class="flag-container rounded-circle">
                                                <img src="{{ asset('assets/frontpage/img/dashboard/flag/id.png') }}" alt="Indonesia Flag"
                                                    class="rounded-circle">
                                        </span>
                                        <span class="lang-name fs-14 text-title">Indonesia</span>
                                    </div>
                                </a>
                                <a href="{{ route('localization.set', 'en') }}">
                                    <div class="dropdown-item" data-lang="en" data-flag="{{ asset('assets/frontpage/img/dashboard/flag/en.png') }}">
                                        <span class="flag-container rounded-circle">
                                                <img src="{{ asset('assets/frontpage/img/dashboard/flag/en.png') }}" alt="UK Flag"
                                                    class="rounded-circle">
                                        </span>
                                        <span class="lang-name fs-14 text-title">English</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Navbaar Top End -->

<!-- Navbar Center Start -->
<div class="navbar-center style-one bg-ash d-none d-lg-block" style="padding:5px 0">
    <div class="container style-one">
        <div class="row align-items-center">
            <div class="col-xl-3 col-lg-2 col-5">
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('assets/frontpage/img/logo.png') }}" alt="Logo" class="logo-light">
                    <img src="{{ asset('assets/frontpage/img/logo-white.png') }}" alt="Logo" class="logo-dark">
                </a>
            </div>
            <div class="col-xl-9 col-lg-10 col-7">
                <div
                    class="contact-card-wrap style-two d-none d-lg-flex flex-wrap align-items-center justify-content-lg-end ">
                    <div class="contact-card d-flex flex-wrap align-items-center">
                      <div class="top-head-1">
                        <p class="label-top">@lang('messages.contact_us')</p>
                        <div class="box-head">
                          <p class="telfon-top"> <i class="ri-phone-line"></i> <a href="tel:622129228000"> +62-21-2922-8000 </a></p>
                          <p class="wa-top"> <i class="ri-whatsapp-line"></i> <a href="https://wa.me/62895414155908"> +62 895-4141-55908 </a></p>
                        </div>
                      </div>
                    </div>
                    <div class="contact-card d-flex flex-wrap align-items-center">
                      <div class="top-head-1">
                        <p class="label-top" style="color:red; font-size:32px; margin-bottom:5px">@lang('messages.emergency')</p>
                        <div class="box-head" style="border:none">
                          <p class="emergency-top"> <i class="ri-phone-line" style="font-size:20px"></i> <a href="tel:62216684686"> +62-21-668-4686 </a></p>
                        </div>
                      </div>
                    </div>
                    <div class="contact-card d-flex flex-wrap align-items-center">
                        <div
                            class="contact-icon d-flex flex-column align-items-center justify-content-center rounded-circle bg-white transition">
                            <a href="{{ env('LINK_GMAP') }}" target="_blank">
                                <img src="{{ asset('assets/frontpage/img/icons/pin-blue.svg') }}" alt="Icon" class="transition">
                            </a>
                        </div>
                        <div class="contact-info">
                            <span class="d-block fs-15 fs-xx-14">@lang('messages.visit_us_on')</span>
                            <p class="font-secondary fw-semibold text-title fs-xx-14 mb-0">Jl. Raya Pluit Selatan No. 2<br> Jakarta 14440</br></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Navbar Center End -->

<!-- Navbar Area Start -->
<div class="navbar-area style-one bg-ash" id="navbar">
    <div class="container style-one">
        <div class="navbar-wrapper d-flex justify-content-between align-items-center p-0">
            <a href="{{ url('/') }}" class="logo d-lg-none">
                <img src="{{ asset('assets/frontpage/img/logo.png') }}" alt="Logo" class="logo-light">
                <img src="{{ asset('assets/frontpage/img/logo-white.png') }}" alt="Logo" class="logo-dark">
            </a>
            <div class="menu-area me-auto">
                <div class="overlay"></div>
                <nav class="menu">
                    <div class="menu-mobile-header">
                        <button type="button" class="menu-mobile-arrow bg-transparent border-0"><i
                                class="ri-arrow-left-s-line"></i></button>
                        <button type="button" class="menu-mobile-close bg-transparent border-0"><i
                                class="ri-close-line"></i></button>
                    </div>
                    <ul class="menu-section p-0 mb-0">
                        <li><a href="{{ route('frontpage.home') }}">@lang('messages.home')</a></li>
                        <li><a href="{{ route('frontpage.about') }}">@lang('messages.about')</a></li>
                        <li class="menu-item-has-children">
                            <a href="javascript:void(0)">@lang('messages.service_information')</a>
                            <ul class="menu-subs menu-column-1">
                                <li><a href="{{ route('frontpage.listPartner') }}">@lang('messages.insurance_partner')</a></li>
                                <li><a href="{{ route('frontpage.inpatientRoom') }}">@lang('messages.hospital_room_service')</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="javascript:void(0)">@lang('messages.news')</a>
                            <ul class="menu-subs menu-column-1">
                                <li><a href="{{ route('frontpage.listArticle') }}">@lang('messages.article')</a></li>
                            </ul>
                        </li>
                        <li><a href="{{ route('frontpage.scheduleDoctor') }}">@lang('messages.doctors')</a></li>
                        <li><a href="{{ route('frontpage.privacyPolicy') }}">@lang('messages.privacy_policy')</a></li>
                        <li><a href="{{ route('frontpage.askDoctor') }}">@lang('messages.ask_the_doctor')</a></li>
                    </ul>
                </nav>
            </div>
            <div class="other-options d-flex flex-wrap align-items-center justify-content-end">
                <div class="option-item d-lg-none">
                    <div class="contact-card-btn">
                        <button
                            class="dropdown-toggle d-flex align-items-center position-relative bg-transparent border-0 ms-auto transition"
                            type="button" data-bs-toggle="dropdown" aria-expanded="true">
                            <img src="{{ asset('assets/frontpage/img/dashboard/icons/dot.svg') }}" alt="Dot Icon" class="action-btn">
                        </button>
                        <div class="dropdown-menu top-1 border-0 round-5">
                            <div class="contact-card-wrap style-two d-flex flex-wrap">
                                <div class="contact-card d-flex flex-wrap align-items-center">
                                    <div
                                        class="contact-icon d-flex flex-column align-items-center justify-content-center rounded-circle bg-ash transition">
                                        <img src="{{ asset('assets/frontpage/img/icons/phone-blue.svg') }}" alt="Icon" class="transition">
                                    </div>
                                    <div class="contact-info">
                                        <span class="d-block fs-15 fs-xx-14">Emergency Line</span>
                                        <a href="tel:622129228000"
                                            class="d-inline-block font-secondary fw-semibold text-title fs-xx-14 hover-text-secondary">(021) 668 4686</a>
                                    </div>
                                </div>
                                <div class="contact-card d-flex flex-wrap align-items-center">
                                    <div
                                        class="contact-icon d-flex flex-column align-items-center justify-content-center rounded-circle bg-ash transition">
                                        <img src="{{ asset('assets/frontpage/img/icons/mail-blue.svg') }}" alt="Icon" class="transition">
                                    </div>
                                    <div class="contact-info">
                                        <span class="d-block fs-15 fs-xx-14">Support Email</span>
                                        <a href="mailto:{{ env('MAIL_HELP_PLUIT') }}"
                                            class="d-inline-block font-secondary fw-semibold text-title fs-xx-14 hover-text-secondary">{{ env('MAIL_HELP_PLUIT') }}</a>
                                    </div>
                                </div>
                                <div class="contact-card d-flex flex-wrap align-items-center">
                                    <div
                                        class="contact-icon d-flex flex-column align-items-center justify-content-center rounded-circle bg-ash transition">
                                        <img src="{{ asset('assets/frontpage/img/icons/pin-blue.svg') }}" alt="Icon" class="transition">
                                    </div>
                                    <div class="contact-info">
                                        <span class="d-block fs-15 fs-xx-14">Visit Us On</span>
                                        <a href="{{ env('LINK_GMAP') }}" target="_blank"
                                            class="d-inline-block font-secondary fw-semibold text-title fs-xx-14 hover-text-secondary">Jl. Raya Pluit Selatan No. 2</a>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('frontpage.appointmentBook') }}"
                                class="btn style-two font-secondary fw-semibold position-relative z-1 round-10">
                                <span>@lang('messages.make_an_appointment')
                                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                        class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon"
                                    class="transition icon-right">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="option-item d-lg-inline-block">
                    {{-- @guest
                        <a href="{{ route('login') }}"
                            class="header-link font-secondary fw-semibold position-relative d-inline-block text-title
                            hover-text-secondary link-hover-secondary transition">
                            <i class="ri-account-circle-line"></i>
                            <span class="d-none d-lg-inline-block">Login</span>
                        </a>
                    @endguest --}}

                    @auth
                        <a href="{{ route('home') }}"
                            class="header-link font-secondary fw-semibold position-relative d-inline-block text-title
                            hover-text-secondary link-hover-secondary transition">
                            <i class="ri-account-circle-line"></i>
                            <span class="d-none d-lg-inline-block">Hi, <strong>{{ Auth::user()->name }}</strong></span>
                        </a>
                    @endauth
                </div>
                <div class="option-item d-lg-none me-0">
                    <button type="button" class="menu-mobile-trigger">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
                <div class="option-item d-none d-lg-block">
                    <a href="{{ route('frontpage.appointmentBook') }}"
                        class="btn style-two font-secondary fw-semibold position-relative z-1 round-10">
                        <span>@lang('messages.make_an_appointment')
                            <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-left">
                        </span>
                        <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Navbar Area End-->
