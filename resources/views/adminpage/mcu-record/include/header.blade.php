<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1f2d3d;
            font-size: 11px;
            line-height: 1.25;
            margin: 0;
            padding-top: 15px; /* jarak aman dari atas biar logo nggak kepotong */
        }

        /* ==== WRAPPER UTAMA (TABLE LAYOUT → aman untuk wkhtmltopdf) ==== */
        .header-wrap {
            width: 100%;
            display: table;
            table-layout: fixed;
            margin-bottom: 10px; /* jarak ke konten berikutnya */
            padding-left: 8px;
            padding-right: 8px;
        }

        .logo-cell {
            display: table-cell;
            width: 90px; /* lebar logo area */
            vertical-align: top;
            text-align: left;
        }

        .logo-cell img {
            height: 55px;   /* ukuran logo */
            margin-top: 2px;
        }

        .text-cell {
            display: table-cell;
            vertical-align: middle;
            text-align: left;
            padding-left: 10px;
        }

        .rs-hospital {
            font-weight: 900;
            letter-spacing: 1px;
            font-size: 20px;
            text-transform: uppercase;
            margin: 0;
        }

        .sub {
            font-size: 10px;
            color: #2b3a48;
            margin: 2px 0;
        }

        .sub strong {
            font-weight: 700;
        }
    </style>
</head>
<body>

@php
    $logo = '';
    $path = public_path('assets/adminpage/img/logo-pluit.png');
    if (file_exists($path)) {
        $logo = 'data:image/png;base64,' . base64_encode(file_get_contents($path));
    }
@endphp

<div class="header-wrap">

    <!-- LOGO KIRI -->
    <div class="logo-cell">
        <img src="{{ $logo }}" alt="Logo RS Pluit">
    </div>

    <!-- TEKS KANAN -->
    <div class="text-cell">
        <p class="rs-hospital">RUMAH SAKIT PLUIT</p>
        <p class="sub">JL. RAYA PLUIT SELATAN NO. 2, JAKARTA UTARA 14440</p>
        <p class="sub">
            <strong>PHONE.</strong> : +6221 29228000, +6221 6685070
            &nbsp;&nbsp;
            <strong>FAX.</strong> : +6221 668 4878
        </p>
        <p class="sub">Website : pluit-hospital.com</p>
    </div>

</div>

</body>
</html>
