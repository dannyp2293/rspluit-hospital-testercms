 <!-- Footer Start -->
 <footer class="footer-area style-one bg-ash">
     <div class="footer-top position-relative z-1 bg-title round-20 pt-120">
         <div class="container style-one">
             <div class="contact-info-box d-flex flex-wrap align-items-center round-15" data-aos="fade-up"
                 data-aos-duration="1100" data-aos-delay="200">
                 <div class="contact-item d-flex flex-wrap align-items-center position-relative z-1">
                     <div
                         class="contact-icon position-relative d-flex flex-column align-items-center justify-content-center rounded-circle bg_primary">
                         <img src="{{ asset('assets/frontpage/img/icons/phone-icon-white.svg') }}" alt="Icon"></div>
                     <div class="contact-info">
                         <span class="d-block text-title lh-1">@lang('messages.emergency_line')</span>
                         <a href="tel:123456789043"
                             class="text-title link-hover-title fs-18 font-secondary fw-semibold">(021) 668 4686
                        </a>
                     </div>
                 </div>
                 <div class="contact-item d-flex flex-wrap align-items-center position-relative z-1">
                     <div
                         class="contact-icon position-relative d-flex flex-column align-items-center justify-content-center rounded-circle bg_primary">
                         <img src="{{ asset('assets/frontpage/img/icons/mail-icon-white.svg') }}" alt="Icon"></div>
                     <div class="contact-info">
                         <span class="d-block text-title lh-1">@lang('messages.support_email')</span>
                         <a href="tel:123456789043"
                             class="text-title link-hover-title fs-18 font-secondary fw-semibold">{{ env('MAIL_HELP_PLUIT') }}</a>
                     </div>
                 </div>
                 <div class="contact-item d-flex flex-wrap align-items-center position-relative z-1">
                     <div
                         class="contact-icon position-relative d-flex flex-column align-items-center justify-content-center rounded-circle bg_primary">
                        <a href="{{ env('LINK_GMAP') }}" target="_blank">
                            <img src="{{ asset('assets/frontpage/img/icons/pin-icon-white.svg') }}" alt="Icon">
                        </a>
                    </div>
                     <div class="contact-info">
                         <span class="d-block text-title lh-1">@lang('messages.visit_us_on')</span>
                         <p class="d-inline-block text-title fs-18 font-secondary fw-semibold mb-0">Jl. Raya Pluit Selatan No. 2 Jakarta 14440</p>
                     </div>
                 </div>
             </div>
             <div class="row pt-120 pb-90">
                 <div class="col-xxl-3 col-xl-4 col-md-6 col-md-6 pe-xxl-4 pe-xl-4 pe-lg-5">
                     <div class="footer-widget mb-30" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="300">
                         <a href="index.html" class="logo d-block mb-32">
                             <img src="{{ asset('assets/frontpage/img/logo-white.png') }}" alt="Logo" class="logo-light">
                             <img src="{{ asset('assets/frontpage/img/logo-white.png') }}" alt="Logo" class="logo-dark">
                         </a>
                         <p class="comp-desc text-white fs-xx-14 mb-22">@lang('messages.with_a_focus_on_compassionate_and_personalized_treatment_we_strive_to_create_a_welcoming_environment_where_patients_feel_valued_respected_and_well_informed_about_their_health')</p>
                         <div class="social-share d-flex align-items-center">
                             <span class="text-white me-3 fs-xx-14">@lang('messages.follow_us')</span>
                             <ul class="social-profile style-two list-unstyled mb-0">
                                 <li><a href="https://www.tiktok.com/@pluithospital?_t=ZS-8unpZd0zhvL&_r=1" target="_blank"
                                         class="d-flex flex-column align-items-center justify-content-center rounded-circle"><i
                                             class="ri-tiktok-fill"></i></a></li>
                                 <li><a href="https://www.instagram.com/accounts/login/?next=https%3A%2F%2Fwww.instagram.com%2Fpluithospital%2F&is_from_rle" target="_blank"
                                         class="d-flex flex-column align-items-center justify-content-center rounded-circle"><i
                                             class="ri-instagram-fill"></i></a></li>
                                 <li><a href="https://www.facebook.com/p/Pluit-Hospital-61552988985086/?locale=it_IT" target="_blank"
                                         class="d-flex flex-column align-items-center justify-content-center rounded-circle"><i
                                             class="ri-facebook-fill"></i></a></li>
                                 <li><a href="https://www.linkedin.com/company/rs-pluit/?originalSubdomain=id" target="_blank"
                                         class="d-flex flex-column align-items-center justify-content-center rounded-circle"><i
                                             class="ri-linkedin-fill"></i></a></li>
                             </ul>
                         </div>
                     </div>
                 </div>
                  <div class="col-xxl-2 offset-xxl-1 col-xl-2 col-md-6 col-md-3 ps-xl-4">
                     <div class="footer-widget mb-30" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="400">
                         <h3 class="footer-widget-title fs-24 fw-extrabold text-white position-relative">@lang('messages.service')
                         </h3>
                         <ul class="footer-menu list-unstyled mb-0">
                            <li>
                                <a href=" {{ route('frontpage.scheduleDoctor') }}" class="link">
                                    <span class="link-container">
                                        <span class="link-title1 title text-white">@lang('messages.doctors_search') </span>
                                        <span class="link-title2 title text_secondary">@lang('messages.doctors_search')</span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                 <a href="{{ route('frontpage.askDoctor') }}" class="link">
                                     <span class="link-container">
                                         <span class="link-title1 title text-white">@lang('messages.ask_the_doctor')</span>
                                         <span class="link-title2 title text_secondary">@lang('messages.ask_the_doctor')</span>
                                     </span>
                                 </a>
                             </li>
                         </ul>
                     </div>
                 </div>
                 <div class="col-xl-3 col-md-3 col-md-6 ps-xxl-57 ps-xl-5">
                     <div class="footer-widget mb-30" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="500">
                         <h3 class="footer-widget-title fs-24 fw-extrabold text-white position-relative">
                            @lang('messages.information')
                         </h3>
                         <ul class="footer-menu list-unstyled mb-0">
                             <li>
                                <a href="{{ route('frontpage.listArticle') }}" class="link">
                                    <span class="link-container">
                                        <span class="link-title1 title text-white">@lang('messages.latest_news')</span>
                                        <span class="link-title2 title text_secondary">@lang('messages.latest_news')</span>
                                    </span>
                                </a>
                             </li>
                             <li>
                                 <a href="{{ route('frontpage.inpatientRoom') }}" class="link">
                                     <span class="link-container">
                                         <span class="link-title1 title text-white">@lang('messages.hospital_room_service')</span>
                                         <span class="link-title2 title text_secondary">@lang('messages.hospital_room_service')</span>
                                     </span>
                                 </a>
                             </li>
                             <li>
                                 <a href="https://www.google.com/maps/dir//Jl.+Pluit+Sel.+No.2,+Pluit,+Kec.+Penjaringan,+Jkt+Utara,+Daerah+Khusus+Ibukota+Jakarta+14440/@-6.1258061,106.7171971,12z/data=!4m8!4m7!1m0!1m5!1m1!1s0x2e6a1dede3184e09:0xd27ab2fd71456fe7!2m2!1d106.799599!2d-6.1258124?entry=ttu&g_ep=EgoyMDI1MDQyMC4wIKXMDSoASAFQAw%3D%3D" class="link">
                                     <span class="link-container">
                                         <span class="link-title1 title text-white">@lang('messages.find_a_location')</span>
                                         <span class="link-title2 title text_secondary">@lang('messages.find_a_location')</span>
                                     </span>
                                 </a>
                             </li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="footer-bottom">
         <div class="container style-one" style="margin-bottom: 2em;">
             <div class="row">
                 <div class="col-md-6 mb-sm-10">
                     <p class="copyright-text mb-0 text-center text-md-start fs-xx-14"><i
                             class="ri-copyright-line"></i><span class="text_primary fw-semibold">RUMAH SAKIT PLUIT</span>
                     </p>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- Footer End -->

 <!-- Back to Top -->
 <div id="progress-wrap" class="progress-wrap style-one">
     <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
         <path id="progress-path" d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
     </svg>
 </div>
