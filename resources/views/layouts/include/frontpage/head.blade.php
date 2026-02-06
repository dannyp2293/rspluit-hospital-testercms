<!DOCTYPE html>
<html lang="zxx">
    <head>
        <script type="application/ld+json">
            {!! json_encode([
                "@context" => "https://schema.org",
                "@type" => "Hospital",
                "name" => "RS Pluit",
                "description" => $settingMetaSeo->meta_description ?? 'RS Pluit adalah rumah sakit unggulan di Jakarta Utara dengan layanan modern dan IGD 24 jam.',
                "url" => $settingMetaSeo->open_graph_url ?? url()->current(),
                "image" => asset('assets/frontpage/gallery/gedung-rspluit1.jpg'),
                "logo" => asset('assets/frontpage/img/logo.png'),
                "address" => [
                    "@type" => "PostalAddress",
                    "streetAddress" => "Jl. Pluit Selatan Raya No.2",
                    "addressLocality" => "Jakarta Utara",
                    "postalCode" => "14450",
                    "addressCountry" => "ID"
                ],
                "telephone" => "+62-21-29228000"
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="index, follow">
        <meta name="description" content="{{ $settingMetaSeo->meta_description ?? 'Pluit Hospital' }}">
        <meta property="og:title" content="{{ $settingMetaSeo->open_graph_title ?? 'Pluit Hospital' }}">
        <meta property="og:description" content="{{ $settingMetaSeo->meta_description ?? 'Pluit Hospital' }}">
        <meta property="og:image" content="{{ $settingMetaSeo->open_graph_image ?? asset('assets/frontpage/gallery/gedung-rspluit1.jpg') }}">
        <meta property="og:url" content="{{ $settingMetaSeo->open_graph_url ?? url()->current() }}">
        <meta property="og:type" content="{{ $settingMetaSeo->open_graph_type ?? 'website' }}">

        <!-- Link of CSS files -->
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/swiper-bundle.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/aos.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/remixicon.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/flaticon_pluit.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/header.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/footer.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/responsive.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/dark-theme.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/custom.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontpage/css/select2.min.css') }}">
        <title>@yield('title')</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/frontpage/img/favicon.ico') }}">
        <link rel="canonical" href="{{ $settingMetaSeo->canonical_url ?? url()->current() }}" />

        <style>
            .bottom-menu-navigation {
                background-color: #f4857c !important;
            }

            .bottom-menu-navigation .nav-link {
                color: white;
            }

            .bottom-menu-navigation .nav-link.disabled {
                opacity: 0.5;
            }

            /* Tinggi slide lebih kecil dari 100vh */
            .hero-slider-one,
            .hero-slide-item {
                height: 75vh;          /* dari sebelumnya 100vh */
                min-height: 480px;     /* cukup untuk mobile & tablet */
            }

            /* Padding vertikal lebih kecil */
            .hero-slide-item {
                padding-top: 40px;     /* dari 100px */
                padding-bottom: 40px;
                overflow: hidden;
            }

            /* Background tetap berada di belakang */
            .hero-bg {
                z-index: 0;
            }

            /* Konten dan tombol di atas background */
            .hero-content,
            .view-more-btn {
                z-index: 2;
            }

            /* Tombol "View More" tetap di kanan bawah tapi lebih padat */
            .view-more-btn {
                position: absolute;
                right: 1rem;
                bottom: 1rem;
                z-index: 2;
            }

            .slider-btn.style-two {
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                width: 100%;
                z-index: 3;
                display: flex;
                justify-content: space-between;
                transform: translateY(-50%);
                padding: 0 1rem;
                pointer-events: none; /* biar tidak menimpa isi slider */
            }

            .slider-btn.style-two .prev-btn,
            .slider-btn.style-two .next-btn {
                /* background-color: rgba(0, 0, 0, 0.5); */
                color: #fff;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                pointer-events: all; /* aktifkan klik */
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
            }

            /* Biar semua card tingginya sama */
            .hospital-card {
                display: flex;
                flex-direction: column;
                height: 100%;
            }

            /* Gambar otomatis menyesuaikan tanpa merusak layout */
            .hospital-img img {
                width: 100%;
                height: 400px; /* Atur tinggi tetap agar konsisten */
                object-fit: contain; /* Crop gambar agar tidak terdistorsi */
                background-color: #f1847d;
            }

             /* Biar semua card tingginya sama */
             .blog-card {
                display: flex;
                flex-direction: column;
                height: 100%;
            }

            /* Gambar otomatis menyesuaikan tanpa merusak layout */
            .blog-img img {
                width: 100%;
                height: 400px; /* Atur tinggi tetap agar konsisten */
                object-fit: contain; /* Crop gambar agar tidak terdistorsi */
                background-color: #f1847d;
            }

            /* .slider-btn.style-two .prev-btn:hover,
            .slider-btn.style-two .next-btn:hover {
                background-color: rgba(0, 0, 0, 0.75);
            } */

            /* Responsif tambahan untuk mobile */
            @media (max-width: 768px) {
                .hero-slide-item {
                    padding-top: 40px;
                    padding-bottom: 100px; /* beri ruang cukup agar View More tidak nempel tombol navigasi */
                }

                .view-more-btn {
                    right: 0.75rem;
                    bottom: 4rem;
                }

                .slider-btn.style-two {
                    top: auto;
                    bottom: 1rem;
                    left: 23%;
                    right: auto;
                    width: auto;
                    transform: none;
                    flex-direction: row;
                    gap: 0.5rem;
                }

                .slider-btn.style-two .prev-btn,
                .slider-btn.style-two .next-btn {
                    width: 36px;
                    height: 36px;
                    /* background-color: rgba(0, 0, 0, 0.6); */
                }

                .hero-area.style-one .hero-slider-one .slider-btn {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    position: absolute;
                    bottom: 30px;
                    left: 30%;
                    transform: translateX(-50%);
                }

                .breadcrumb-wrap {
                    margin: 0 20px;
                    padding: 6px 0 63px !important;
                }
            }
        </style>

        @stack('style-css')
    </head>
    <body>
        <!-- Theme Switcher Start -->
        <div class="switch-theme-mode">
            <label id="switch" class="switch">
                <input type="checkbox" onchange="toggleTheme()" id="slider">
                <span class="slider round"></span>
            </label>
        </div>
        <!-- Theme Switcher End -->

        <!-- Custom Cursor -->
        <div class="cursor style-one"></div>
        <div class="cursor-inner style-one"></div>

