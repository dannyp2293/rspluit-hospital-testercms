@extends('layouts.base-frontpage')
@section('title', 'Tanya Dokter')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-3 position-relative z-1 round-20"
        style="margin: 0 20px; padding: 225px 0; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-ask-the-doctor.jpg') }}');
               background-position: left top;
               background-size: 100% auto;">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-2.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            {{-- <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">@lang('messages.ask_the_doctor')</span>
            </h2> --}}
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Contact Us Section Start -->
<div class="container style-one pb-90">
    @include('layouts.include.frontpage.message')
    <div class="row pb-90">
        <div class="text-center">
            <h2 class="section-title fw-black text-title text-center mb-35">Tanya Dokter</h2>
        </div>
        <div class="col-xxl-7 col-xl-6 pe-xxl-4">
            <div class="form-box style-one round-20 mb-30">
                <form action="{{ route('frontpage.submitAskDoctor') }}"
                      method="post" class="contact-form form-wrapper" id="askdoctor-form">
                    @csrf

                    <div class="row gx-xl-3">
                        {{-- Nama --}}
                        <div class="col-md-12">
                            <div class="form-group position-relative mb-20">
                                <label for="patient_name" class="form-label">Nama Pasien</label>
                                <input type="text" name="patient_name" id="patient_name" required class="w-100 ht-60 round-10 bg-ash text-para border-0" placeholder="Nama lengkap">
                                @error('patient_name')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="patient_email" class="form-label">Email</label>
                                <input type="email" name="patient_email" id="patient_email" required class="w-100 ht-60 round-10 bg-ash text-para border-0" placeholder="nama@email.com">
                            </div>
                        </div>

                        {{-- No. Telepon --}}
                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="patient_phone_no" class="form-label">No. Telepon/HP</label>
                                <input type="tel" name="patient_phone_no" id="patient_phone_no" required class="w-100 ht-60 round-10 bg-ash text-para border-0" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="patient_gender" class="form-label">Jenis Kelamin</label>
                                <select name="patient_gender" id="patient_gender" class="w-100 ht-60 round-10 bg-ash text-para border-0" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="M">Laki-laki</option>
                                    <option value="F">Wanita</option>
                                </select>
                                @error('patient_gender')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                                @enderror
                            </div>
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="col-md-6">
                            <div class="form-group mb-20">
                                <label for="patient_date_of_birth" class="form-label">Tanggal Lahir</label>
                                <input type="date" name="patient_date_of_birth" id="patient_date_of_birth" required class="w-100 ht-60 round-10 bg-ash text-para border-0">
                            </div>
                        </div>

                        {{-- Pertanyaan --}}
                        <div class="col-12">
                            <div class="form-group mb-20">
                                <label for="question_text" class="form-label">Pertanyaan</label>
                                <textarea name="question_text" id="question_text" cols="30" rows="10" placeholder="Tulis pertanyaan untuk dokter di sini" class="w-100 round-10 bg-ash text-para border-0 resize-0"></textarea>
                                @error('question_text')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                                @enderror
                            </div>
                        </div>

                        {{-- Allow Publish --}}
                        <div class="col-6">
                            <div class="form-group mb-20">
                                <input type="hidden" name="is_allow_published" value="0">
                                <input type="checkbox" name="is_allow_published" id="is_allow_published" value="1">
                                <label class="custom-control-label" for="is_allow_published">Izinkan dipublikasikan</label>
                            </div>
                        </div>

                        {{-- reCAPTCHA --}}
                        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                        <input type="hidden" name="recaptcha_action" value="askdoctor">

                        <div class="col-12">
                            <button type="submit" id="btn-submit-askdoctor" class="btn style-two font-secondary fw-semibold position-relative z-1 round-10">
                                <span>Send Message
                                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-xxl-5 col-xl-6 ps-xxl-0">
            <div class="comp-map style-two w-100 round-20 mb-30">
                <iframe width="600" height="450" style="border:0; border-radius: 20px;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Pluit+Hospital&z=17&output=embed"></iframe>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: -4em;">
        <section class="askdoctor-section">
            <div class="askdoctor-overlay" data-aos="fade-up" data-aos-duration="1100" data-aos-delay="200">
                <div class="text-center">
                    <h2 class="section-title fw-black text-title text-center mb-35">Pertanyaan Pasien</h2>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper askdoctor-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($patientQuestions as $patientQuestion)
                        <div class="swiper-slide askdoctor-card">
                            <div class="askdoctor-wrapper">
                                <div class="askdoctor-left">
                                    <h3 class="askdoctor-name">{{ ucfirst($patientQuestion->patient_name) }}</h3>
                                </div>
                                <div class="askdoctor-right">
                                    {{ $patientQuestion->question_text }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('script-js')
<script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}"></script>
<script>
(function(){
  'use strict';

  const SITEKEY = @json(env('NOCAPTCHA_SITEKEY'));
  const ACTION  = 'askdoctor';
  const $form   = document.getElementById('askdoctor-form');
  const $btn    = document.getElementById('btn-submit-askdoctor');
  const $token  = document.getElementById('g-recaptcha-response');
  const $pubCbx = document.getElementById('is_allow_published');

  if ($pubCbx) {
    $pubCbx.addEventListener('change', function(){
      this.value = this.checked ? 1 : 0;
    }, {passive:true});
    $pubCbx.dispatchEvent(new Event('change'));
  }

  function setSubmittingState(isSubmitting) {
    if (!$btn) return;
    if (isSubmitting) {
      $btn.setAttribute('disabled','disabled');
      $btn.dataset.originalText = $btn.innerHTML;
      $btn.innerHTML = '<span>Mengirim...</span>';
    } else {
      $btn.removeAttribute('disabled');
      if ($btn.dataset.originalText) $btn.innerHTML = $btn.dataset.originalText;
    }
  }

  function getRecaptchaToken() {
    return new Promise((resolve, reject) => {
      if (typeof grecaptcha === 'undefined' || !grecaptcha.execute) {
        return reject(new Error('reCAPTCHA belum siap'));
      }
      grecaptcha.execute(SITEKEY, { action: ACTION })
        .then(resolve)
        .catch(reject);
    });
  }

  async function handleSubmit(e){
    if (!$form) return;
    e.preventDefault();
    setSubmittingState(true);

    try {
      const t = await getRecaptchaToken();
      if ($token) $token.value = t || '';
      if (!$token || !$token.value) {
        setSubmittingState(false);
        alert('Verifikasi keamanan gagal dimuat. Mohon muat ulang halaman dan coba lagi.');
        return;
      }
      $form.submit();
    } catch (err) {
      console.error('reCAPTCHA error:', err);
      setSubmittingState(false);
      alert('Terjadi kendala pada verifikasi keamanan. Silakan coba lagi.');
    }
  }

  if ($form) $form.addEventListener('submit', handleSubmit, {passive:false});

  (function waitForRecaptcha(attempt=0){
    if (attempt > 50) return;
    if (typeof grecaptcha === 'undefined') {
      return setTimeout(() => waitForRecaptcha(attempt+1), 100);
    }
  })();

  // Swiper
  new Swiper('.askdoctor-swiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    breakpoints: {
      0: { slidesPerView: 1, spaceBetween: 20 },
      768: { slidesPerView: 2, spaceBetween: 20 },
      992: { slidesPerView: 3, spaceBetween: 30 },
    }
  });
})();
</script>
@endpush
