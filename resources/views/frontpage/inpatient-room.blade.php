@extends('layouts.base-frontpage')
@section('title', 'Inpatient Rooms')
@push('style-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/fonts/slick.eot">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/fonts/slick.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/fonts/slick.ttf">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/fonts/slick.woff">
    <style>
        .slick-prev:before,
        .slick-next:before {
            color: #000D44;
        }
    </style>
@endpush
@section('content')
    <!-- Breadcrumb Section Start -->
    <div class="breadcrumb-area bg-ash">
        <div class="bg-f bg-2 position-relative z-1 round-20"
            style="margin: 0 20px; padding: 300px 0 303px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-inpatient-room.jpg') }}')">
            <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape"
                class="br-shape-one position-absolute z-1 bounce">
            <div class="container">
                <h2 class="section-title fw-bold text-white text-center mb-13">
                    <span class="breadcrumb-area-style">
                        @lang('messages.inpatient_room')
                    </span>
                </h2>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- FAQ Section Start -->
    <div class="container style-one ptb-120">
        <div class="row">
            <div class="col-xl-10 offset-xl-1">
                <div class="accordion style-two" id="accordionExample_one" data-aos="fade-up" data-aos-duration="1100"
                    data-aos-delay="300">
                    <!-- EXECUTIVE -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseExecutive" aria-expanded="false" aria-controls="collapseExecutive"
                        role="button">
                        <div class="accordion-header" id="headingExecutive">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    EXECUTIVE
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 4.000.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseExecutive" class="accordion-collapse collapse" aria-labelledby="headingExecutive"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/executive.jpg') }}" alt="Kamar Executive"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Air Conditioner
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Telepon sambungan
                                                langsung keluar</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> 3 buah cable TV
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Koneksi Wifi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lemari ES</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ruang Tamu</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ruang Tidur
                                                Keluarga</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> 2 Kamar Mandi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pantry</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ruang Makan</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Parcel Perawatan
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tempat Parkir
                                                gratis untuk 1 mobil</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUPER VIP -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseSuperVip" aria-expanded="false" aria-controls="collapseSuperVip"
                        role="button">
                        <div class="accordion-header" id="headingSuperVip">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    SUPER VIP
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 2.200.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseSuperVip" class="accordion-collapse collapse" aria-labelledby="headingSuperVip"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/supervip.jpg') }}" alt="Kamar Super VIP"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Telepon sambungan
                                                langsung keluar</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> TV</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Koneksi Wifi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lemari ES</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ruang Tamu 2 Sofa
                                                Bed</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Parcel Perawatan
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ruang Makan</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tempat Parkir
                                                gratis untuk 1 mobil</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VIP -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseVip" aria-expanded="false" aria-controls="collapseVip" role="button">
                        <div class="accordion-header" id="headingVip">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    VIP
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 1.600.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseVip" class="accordion-collapse collapse" aria-labelledby="headingVip"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/vip.jpg') }}" alt="Kamar VIP" class="img-fluid rounded shadow-sm"
                                        style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Telepon sambungan
                                                langsung keluar</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> TV</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Koneksi Wifi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lemari ES</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kursi Tamu</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> 1 Sofa Bed</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi</li>
                                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tempat Parkir
                                                gratis untuk 1 mobil</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KELAS I -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseKelas1" aria-expanded="false" aria-controls="collapseKelas1"
                        role="button">
                        <div class="accordion-header" id="headingKelas1">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    KELAS I
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 750.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseKelas1" class="accordion-collapse collapse" aria-labelledby="headingKelas1"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/kelas1.jpg') }}" alt="Kamar Kelas I"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tiap Kamar 2 (dua) tempat
                                        tidur</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> TV</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- KELAS II -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseKelas2" aria-expanded="false" aria-controls="collapseKelas2"
                        role="button">
                        <div class="accordion-header" id="headingKelas2">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    KELAS II
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 550.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseKelas2" class="accordion-collapse collapse" aria-labelledby="headingKelas2"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/kelas2.png') }}" alt="Kamar Kelas II"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tiap Kamar 3 (tiga)
                                        tempat tidur</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- KELAS III -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseKelas3" aria-expanded="false" aria-controls="collapseKelas3"
                        role="button">
                        <div class="accordion-header" id="headingKelas3">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    KELAS III
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 260.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseKelas3" class="accordion-collapse collapse" aria-labelledby="headingKelas3"
                            data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/kelas3.jpg') }}" alt="Kamar Kelas III"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tiap Kamar 8 (delapan)
                                        tempat tidur</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- KELAS UTAMA ANAK -->
                    <div class="accordion-item collapsed round-10" data-bs-toggle="collapse"
                        data-bs-target="#collapseKelasAnak" aria-expanded="false" aria-controls="collapseKelasAnak"
                        role="button">
                        <div class="accordion-header" id="headingKelasAnak">
                            <div class="accordion-button d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="accord-arrow">
                                        <i class="ri-add-line plus"></i>
                                        <i class="ri-subtract-line minus"></i>
                                    </span>
                                    KELAS UTAMA ANAK
                                </div>
                                {{-- <span class="badge bg-success text-white ms-auto">Rp 1.250.000 / hari</span> --}}
                            </div>
                        </div>
                        <div id="collapseKelasAnak" class="accordion-collapse collapse"
                            aria-labelledby="headingKelasAnak" data-bs-parent="#accordionExample_one">
                            <div class="accordion-body me-xxl-5 pe-xxl-5">
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('assets/frontpage/img/room/kelasutamaanak.jpg') }}" alt="Kamar Kelas Utama Anak"
                                        class="img-fluid rounded shadow-sm" style="width:100%">
                                </div>
                                <h5 class="mb-3 fw-bold text-primary">Fasilitas yang tersedia:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> AC</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Tiap Kamar 1 (satu)
                                        Tempat tidur</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sofa Bed</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> TV</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lemari Es</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kamar Mandi di dalam</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQ Section End -->
@endsection

@push('script-js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.about-gallery').slick({
                autoplay: true,
                autoplaySpeed: 2000,
                dots: true,
                infinite: true,
                speed: 500,
                fade: true,
                cssEase: 'linear'
            });
        });
    </script>
@endpush
