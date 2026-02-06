@extends('layouts.base-frontpage')
@section('title', 'About')
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-2 position-relative z-1 round-20"
            style="margin: 0 20px; padding: 200px 0 103px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-about.jpg') }}')">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-2.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            <h2 class="section-title fw-bold text-center mb-13">
                <span class="breadcrumb-area-style">
                    @lang('messages.about_us')
                </span>
            </h2>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- FAQ Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-7">
            <div class="accordion style-two" id="accordionExample_one">
                <div class="accordion-item round-10" data-bs-toggle="collapse" data-bs-target="#collapseFour"
                    aria-controls="collapseFour" role="button">
                    <div class="accordion-header" id="headingFour">
                        <div class="accordion-button">
                            <span class="accord-arrow">
                                <i class="ri-add-line plus"></i>
                                <i class="ri-subtract-line minus"></i>
                            </span>
                            Sejarah & Perkembangan
                        </div>
                    </div>
                    <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="headingFour"
                        data-bs-parent="#accordionExample_one">
                        <div class="accordion-body me-xxl-5 pe-xxl-5">
                            <p class="me-xxl-5 mt-2">
                                Rumah Sakit Pluit diresmikan pada tanggal 28 Agustus 1996 oleh Menteri Kesehatan RI
                                Prof. Dr. Sujudi.
                                Dibangun sebagai salah satu bentuk kepedulian para dokter dan pengusaha yang mempunyai
                                perhatian besar terhadap
                                semakin meningkatnya kebutuhan masyarakat akan pelayanan di bidang kesehatan.
                                RUMAH SAKIT PLUIT berlokasi di Jl Raya Pluit Selatan No.2, Penjaringan, Jakarta Utara,
                                merupakan Rumah Sakit umum
                                swasta modern yang dilengkapi berbagai peralatan canggih dan didukung oleh tim dokter
                                spesialis
                                dan subspesialis yang ahli dibidangnya, serta mengikuti perkembangan ilmu pengetahuan
                                kedokteran.
                            </p>
                            <br>
                            <p class="me-xxl-5">
                                Seiring dengan berjalannya waktu, Rumah Sakit Pluit semakin berkembang dan telah
                                memantapkan posisinya sebagai salah satu rumah sakit swasta
                                papan atas di Jakarta. Berbagai fasilitas berbasis teknologi terkini, seperti :
                                MSCT Scan 64 Slice, ESWL, Ruang Perawatan Intensif untuk Bayi (NICU), anak (PICU),
                                dewasa (ICU)
                                serta berbagai tindakan bedah Minimal Invasif telah tersedia di Rumah Sakit Pluit.
                            </p>
                            <br>
                            <p class="me-xxl-5">
                                Dengan usaha seluruh jajaran manajemen dokter dan karyawan, Rumah sakit Pluit terus
                                mengadakan perbaikan tanpa henti
                                di segala bidang dalam usaha memenuhi kebutuhan masyarakat.
                                Terbukti dengan keberhasilan memperoleh Sertifikasi Akreditasi Rumah Sakit dan
                                Sertifikat ISO 9001:2008 untuk Instalasi Gawat Darurat dan Radiologi.
                                Selain itu di tahun 2004 telah dibangun Rumah Sakit Gading Pluit,
                                sebagai Sister Hospital Rumah Sakit Pluit yang pertama di kawasan Kelapa Gading.
                                Rumah Sakit Gading Pluit juga hadir sebagai rumah sakit swasta modern yang dilengkapi
                                berbagai fasilitas diagnostic unggul , seperti : Cyclotron and Pet CT Scan (pertama di
                                Indonesia), MRI 1,5 Testa, Heart and Vascular Center dan lain-lain.
                            </p>
                            <br>
                            <p class="me-xxl-5">
                                Pada tahun 2017, Rumah Sakit PLUIT berhasil mencapai penilaian PARIPURNA yang diberikan
                                oleh Komisi Akreditasi Rumah Sakit (KARS).
                                Hal ini membuktikan bahwa kami selalu berusaha
                                untuk menyediakan pelayanan kesehatan terbaik berorentasi pada mutu dan keselamatan
                                pasien.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="accordion-item collapsed round-10" data-bs-toggle="collapse" data-bs-target="#collapseFive"
                    aria-expanded="false" aria-controls="collapseFive" role="button">
                    <div class="accordion-header" id="headingFive">
                        <div class="accordion-button">
                            <span class="accord-arrow">
                                <i class="ri-add-line plus"></i>
                                <i class="ri-subtract-line minus"></i>
                            </span>
                            Visi & Misi
                        </div>
                    </div>
                    <div id="collapseFive" class="accordion-collapse collapse " aria-labelledby="headingFive"
                        data-bs-parent="#accordionExample_one">
                        <div class="accordion-body me-xxl-5 pe-xxl-5">
                            <h5 class="mt-2">VISI</h5>
                            <p class="me-xxl-5">Menjadikan RS Pluit sebagai RS yang bermutu dan menjadi pilihan
                                masyarakat</p>
                            <br>

                            <h5>MISI</h5>
                            <ol>
                                <li>Memberikan pelayanan kesehatan yang sesuai dengan kemajuan ilmu pengetahuan dan
                                    teknologi</li>
                                <li>Memberikan pelayanan yang baik dan bermutu serta berorientasi pada keselamatan
                                    pasien</li>
                                <li>Mengembangkan SDM yg profesional serta sarana & prasarana yang berkualitas</li>
                            </ol>
                            <br>

                            <h5>TUJUAN</h5>
                            <p class="me-xxl-5">Meningkatkan kepuasan pasien dan kesejahteraan karyawan</p>
                        </div>
                    </div>
                </div>

                {{-- <div class="accordion-item collapsed round-10" data-bs-toggle="collapse" data-bs-target="#collapseSix"
                    aria-expanded="false" aria-controls="collapseSix" role="button">
                    <div class="accordion-header" id="headingSix">
                        <div class="accordion-button">
                            <span class="accord-arrow">
                                <i class="ri-add-line plus"></i>
                                <i class="ri-subtract-line minus"></i>
                            </span>
                            Penghargaan
                        </div>
                    </div>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionExample_one">
                        <div class="accordion-body me-xxl-5 pe-xxl-5">
                            <p class="me-xxl-5">It is a long established fact that a reader will be distracted by the
                                readable content of a page when looking at its layout the point of using lorem Ipsum is
                                that it has a more-or-less normal distribution of letters as opposed to using content
                                here content here making it look like readable englis many desktop publishing packages
                                and web page editors now use</p>
                        </div>
                    </div>
                </div> --}}

                <div class="accordion-item collapsed round-10">
                    <div class="accordion-header" id="headingSeven">
                        <div class="accordion-button collapsed"
                             data-bs-toggle="collapse"
                             data-bs-target="#collapseSeven"
                             aria-expanded="false"
                             aria-controls="collapseSeven"
                             role="button">
                            <span class="accord-arrow">
                                <i class="ri-add-line plus"></i>
                                <i class="ri-subtract-line minus"></i>
                            </span>
                            Gallery
                        </div>
                    </div>
                    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                         data-bs-parent="#accordionExample_one">
                        <div class="accordion-body me-xxl-5 pe-xxl-5">
                            <div class="testimonial-slider-four swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="testimonial-card style-five">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="d-flex justify-content-center">
                                                        <img src="{{asset('assets/frontpage/gallery/gedung-rspluit1.jpg')}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="testimonial-card style-five">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="d-flex justify-content-center">
                                                    <img src="{{asset('assets/frontpage/gallery/gedung-rspluit2.jpg')}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="testimonial-card style-five">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="d-flex justify-content-center">
                                                    <img src="{{asset('assets/frontpage/gallery/gedung-rspluit3.jpg')}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slider buttons -->
                                <div class="slider-btn style-two">
                                    <button class="prev-btn testimonial-prev d-flex flex-column align-items-center justify-content-center border-0 rounded-circle transition">
                                        <i class="ri-arrow-left-s-line"></i>
                                    </button>
                                    <button class="next-btn testimonial-next d-flex flex-column align-items-center justify-content-center border-0 rounded-circle transition">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="comp-map style-two w-100 round-20 mb-30">
                <iframe
                    width="600"
                    height="450"
                    style="border:0; border-radius: 20px;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q=Pluit+Hospital&z=17&output=embed">
                </iframe>
            </div>
        </div>
    </div>
</div>
<!-- FAQ Section End -->
@endsection

@push('script-js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.testimonial-prev, .testimonial-next').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
</script>
@endpush
