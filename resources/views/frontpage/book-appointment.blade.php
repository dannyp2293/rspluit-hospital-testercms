@extends('layouts.base-frontpage')
@section('title', 'Book Appointment')
@push('style-css')
    {{-- <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"> --}}
    <link rel="stylesheet" href="{{ asset('assets/frontpage/css/jquery-ui.css') }}">
    <style>
        .select2-container--default .select2-selection--single {
            padding-left: 1em;
            padding-bottom: 3.5em;
            background-color: #F5F7FA !important;
            border-radius: 10px !important;
            color: #555555 !important;
            border: 0 !important;
            word-wrap: normal !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444 !important;
            line-height: 57px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            padding: 28px 26px !important;
            background-image: url(/assets/frontpage/img/icons/down-arrow-1.svg) !important;
            background-size: 12px !important;
            background-repeat: no-repeat !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-position: calc(100% - 18px) 50% !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
                display: none !important;
        }

        .select2-results__option[aria-selected] {
            cursor: pointer !important;
            color: #444 !important;
        }

        .ui-datepicker td a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            margin: auto;
            text-align: center;
        }

        .available-day a {
            background-color: #04ce78 !important; /* Hijau */
            color: #fff !important;
            border-radius: 50% !important;
            width: 32px;
            height: 32px;
            line-height: 32px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .available-day a:hover {
            background-color: #218838 !important; /* Hijau lebih gelap saat hover */
        }

        .unavailable-day a {
            background-color: #dc3545 !important; /* Merah */
            color: #fff !important;
            border-radius: 50% !important;
            width: 32px;
            height: 32px;
            line-height: 32px;
            font-weight: bold;
            opacity: 0.6;
            cursor: not-allowed;
        }

        .holiday-day a {
            background-color: #ffcdd2 !important; /* merah muda */
            color: #000 !important;
        }

        /* Cuti: warna abu-abu dan ikon cuti */
        .leave-day a {
            background-color: #6c757d !important; /* Abu-abu */
            color: #fff !important;
            border-radius: 50% !important;
            width: 32px;
            height: 32px;
            line-height: 32px;
            font-weight: bold;
            font-size: 14px;
            position: relative;
        }

        .leave-day a::after {
            content: '🏖️'; /* Ikon cuti */
            position: absolute;
            top: 2px;
            left: 2px;
            font-size: 16px;
        }

        .leave-day a:hover {
            background-color: #5a6268 !important; /* Abu-abu lebih gelap saat hover */
        }
    </style>
@endpush
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-4 position-relative z-1 round-20"
    style="margin: 0 20px; padding: 100px 0 150px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-appointment.jpg') }}')">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">Book Appointment</span>
            </h2>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Appointment Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-8 pe-xxl-4">
            <div class="form-box style-two round-20">
                <!-- Tambahan info penting -->
                <div class="text-center mb-4" style="background: #04ce78; color: #ffffff; border-radius: 12px; font-size: 16px; font-weight: 500; padding: 14px 20px;">
                    <span style="font-size: 20px; margin-right: 6px;">📅</span>
                    Perjanjian online hanya berlaku hingga <strong>H-1 jam</strong> sebelum jadwal praktek dokter dimulai. <br class="d-none d-md-block">
                    <span class="d-inline-block mt-1">Mohon periksa kembali jadwal sebelum mendaftar.</span>
                </div>

                <form action="#" class="form-wrapper">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="fs-24 fw-extrabold text-title mb-20">Data Perjanjian</h3>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-25">
                                <label for="doctor" class="form-label">Dokter <span class="text-danger">*</span></label>
                                <select class="w-100 ht-50 bg-ash round-10 text-para border-0 doctor_id" name="doctor_id" id="doctor_id">
                                    <option value="">Select Doctor</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">
                                            {{ $doctor->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-doctor_id"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="visit_date" class="form-label">Tanggal Kunjungan <span class="text-danger">*</span></label>
                                <input type="text" name="visit_date" id="visit_date" class="w-100 ht-50 bg-ash round-10 text-para border-0" readonly>

                                <span class="text-danger error-visit_date"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="hour" class="form-label">Jam <span class="text-danger">*</span></label>
                                <select name="hour" id="hour" class="form-control">
                                    <option value="">-- Pilih --</option>
                                </select>

                                <span class="text-danger error-hour"></span>
                            </div>
                        </div>

                        <div class="col-12">
                            <h3 class="fs-24 fw-extrabold text-title mb-20">Data Pasien</h3>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="patient_name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="patient_name" id="patient_name" class="w-100 ht-50 bg-ash round-10 text-para border-0">

                                <span class="text-danger error-patient_name"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="birth_date" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="birth_date" id="birth_date" class="w-100 ht-50 bg-ash round-10 text-para border-0">

                                <span class="text-danger error-birth_date"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="phone_number" class="form-label">No Handphone <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" id="phone_number" class="w-100 ht-50 bg-ash round-10 text-para border-0">

                                <span class="text-danger error-phone_number"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="nik" name="nik" id="nik" class="w-100 ht-50 bg-ash round-10 text-para border-0">

                                <span class="text-danger error-nik"></span>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="tanpa_nik" name="tanpa_nik">
                                <label class="form-check-label" for="tanpa_nik">
                                    Centang jika tidak memiliki NIK
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="w-100 ht-50 bg-ash round-10 text-para border-0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="w-100 ht-50 bg-ash round-10 text-para border-0">
                                    <option value="">-- Pilih --</option>
                                    <option value="M">Laki-laki</option>
                                    <option value="F">Perempuan</option>
                                </select>

                                <span class="text-danger error-gender"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group position-relative mb-25">
                                <label for="payer_type" class="form-label">Jenis Pembayaran <span class="text-danger">*</span></label>
                                <select name="payer_type" id="payer_type" class="w-100 ht-50 bg-ash round-10 text-para border-0">
                                    <option value="">-- Pilih --</option>
                                    <option value="private">Pribadi</option>
                                    <option value="insurance">Asuransi</option>
                                    <option value="corporate">Corporate</option>
                                </select>

                                <span class="text-danger error-payer_type"></span>
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-danger mb-2">Wajib Diisi (*)</small><br />
                        </div>

                        <div class="text-danger error-g-recaptcha-response"></div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn style-two position-relative z-1 round-6 mb-10">
                                <span>Book Appointment
                                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Loading Overlay -->
                <div id="loading-overlay" style="
                    display: none;
                    position: fixed;
                    top: 0; left: 0; right: 0; bottom: 0;
                    background: rgba(255, 255, 255, 0.8);
                    z-index: 9999;
                    text-align: center;
                    padding-top: 200px;
                    font-size: 24px;
                    font-weight: bold;
                    color: #333;
                ">
                    <div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem;"></div>
                    <div style="margin-top: 20px;">Sedang diproses...</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <aside class="sidebar me-xxl-3">
                <div class="doctor-card-container d-none">
                    <div class="doctor-card h-100 style-three mb-30 round-20 d-flex flex-column">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-4">
                                    <img src="" alt="Image" class="round-10 img-fluid img-photo">
                                </div>
                                <div class="col-8">
                                    <div class="doctor-info">
                                        <div class="doctor-name">
                                          <h6 class="fw-extrabold"><a href="#" class="text-title hover-text-primary doctor_full_name"></a></h6>
                                        </div>
                                        <div class="doctor-specialty">
                                          <span>Medical Specialty</span>
                                        </div>
                                        <div class="doctor-description">
                                            <span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                          <div class="row table-responsive mt-2 text-center divider-doctor-schedule-card" style="padding: 0 10px 9px;">
                              <table class="table table-striped table-schedule-doctor">
                                  <thead>
                                      <tr>
                                          <th style="width:40%;">Hari</th>
                                          <th style="width:40%;">Jam</th>
                                      </tr>
                                  </thead>
                                  <tbody></tbody>
                              </table>
                          </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
<!-- Appointment Section End -->
@endsection

@push('script-js')
<script src="{{ asset('assets/frontpage/js/axios.min.js') }}"></script>
<script src="{{ asset('assets/frontpage/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/frontpage/js/sweetalert2@11.js') }}"></script>
<script src="{{ asset('assets/frontpage/js/qrcode.min.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}"></script>
<script>
    $(document).ready(function() {
        $('.doctor_id').select2();

         // === Toggle NIK jika centang 'tanpa_nik' ===
        $('#tanpa_nik').on('change', function () {
            if ($(this).is(':checked')) {
                $('#nik').val('').prop('disabled', true);
            } else {
                $('#nik').prop('disabled', false);
            }
        });

        // === Inisialisasi saat halaman pertama kali dimuat ===
        if ($('#tanpa_nik').is(':checked')) {
            $('#nik').val('').prop('disabled', true);
        }

        $('.doctor_id').on('change', function() {
            var doctorId = $(this).val();

            if (doctorId  ) {
                $.ajax({
                    url: '/appointment/get/doctor/info/' + doctorId,
                    type: 'GET',
                    success: function(response) {
                        // console.log(response)
                        if (response.status == 'success') {
                            // Tampilkan card dokter
                            $('.doctor-card-container').removeClass('d-none').fadeIn(); // Hilangkan 'hide' dan tampilkan card

                            // Update gambar
                            $('.doctor-card .img-photo').attr('src', response.data.image_url);

                            // Update nama dokter
                            $('.doctor-card .doctor-name a').text(response.data.full_name);

                            // Update spesialisasi
                            $('.doctor-specialty span').text(response.data.specialty.name_id);

                            $('.doctor-description span').text(response.data.description);

                            // Update jadwal praktek
                            var scheduleHtml = '';
                            response.data.schedules.forEach(function(item) {
                                scheduleHtml += `
                                    <tr>
                                        <td>${item.day_of_week}</td>
                                        <td>${item.start_time.substring(0,5)} - ${item.end_time.substring(0,5)}</td>
                                    </tr>
                                `;

                                // ✅ IMPROVE: tampilkan note jika ada
                                if (item.note && item.note.trim() !== '') {
                                    scheduleHtml += `
                                        <tr>
                                            <td colspan="2" class="text-start" style="font-size: 0.9em; color: #666; padding-top: 10px;">
                                                <em>Note: ${item.note}</em>
                                            </td>
                                        </tr>
                                    `;
                                }
                            });
                            $('.table-schedule-doctor tbody').html(scheduleHtml);

                            // Update Booking Summary
                            $('.booking-list li:nth-child(3) span:last-child').text(response.data.full_name);

                            if (response.data.is_available_online_appointment === false) {
                                const callCenter = '{{ env('PLUIT_CALL_CENTER', '021-29228000') }}';

                                Swal.fire({
                                    icon: 'info',
                                    title: 'Perjanjian via Telepon',
                                    html: `Tenaga medis ini hanya bisa melakukan perjanjian via telepon.<br>
                                        Silakan hubungi Call Center Pluit Hospital di <br/> <b>${callCenter}</b>.`
                                });

                                // Nonaktifkan tombol submit
                                $('.form-wrapper button[type="submit"]').prop('disabled', true)
                                    .addClass('btn-secondary')
                                    .removeClass('style-two');
                            } else {
                                // Aktifkan kembali kalau dokter lain bisa online
                                $('.form-wrapper button[type="submit"]').prop('disabled', false)
                                    .removeClass('btn-secondary')
                                    .addClass('style-two');
                            }
                        } else {
                            alert('Doctor not found');
                            $('.doctor-card-container').hide();
                        }
                    },
                    error: function(xhr) {
                        // console.log(xhr.responseText);
                        alert('Something went wrong');
                        $('.doctor-card-container').hide();
                    }
                });
            } else {
                // Kalau user pilih kosong, hide lagi card-nya
                $('.doctor-card-container').hide();
            }
        });

        window.appointmentModalFooterText = @json(config('services.appointment_modal_footer_text'));

        // Simpan data appointment improvement generate nomor appointment
        $('.form-wrapper').on('submit', function(e) {
            e.preventDefault();

            $('.text-danger').text('');
            let payer_type = $('#payer_type').val();
            let business_partner_code = 'PERSONAL';
            let is_personal_payer = 1;
            if (payer_type === 'insurance' || payer_type === 'corporate') {
                business_partner_code = '{{ env('INSURANCE_CODE', 'PT00118') }}';
                is_personal_payer = 0;
            }

            Swal.fire({
                title: 'Konfirmasi',
                text: "Apakah Anda yakin data sudah benar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ Tambahan validasi jika centang tanpa_nik tapi usia >= 17 tahun
                    const isTanpaNik = $('#tanpa_nik').is(':checked');
                    const birthDateValue = $('#birth_date').val();
                    const nikValue = $('#nik').val();

                    if (isTanpaNik) {
                        if (!birthDateValue) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Tanggal Lahir wajib diisi',
                                text: 'Untuk memverifikasi usia pasien tanpa NIK.'
                            });
                            return;
                        }

                        const birthDate = new Date(birthDateValue);
                        const today = new Date();
                        let age = today.getFullYear() - birthDate.getFullYear();
                        const m = today.getMonth() - birthDate.getMonth();
                        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                        }

                        if (age >= 17) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'NIK Wajib Diisi',
                                html: 'Pasien berusia <b>17 tahun atau lebih</b> wajib mengisi NIK.'
                            }).then(() => {
                                window.location.reload();
                            });
                            return;
                        }
                    }

                    var $submitButton = $('.form-wrapper').find('.submit-button');
                    $submitButton.prop('disabled', true).text('Memproses...');
                    $('#loading-overlay').fadeIn();

                    var enableTimeout = setTimeout(function() {
                        $submitButton.prop('disabled', false).text('Simpan');
                        $('#loading-overlay').fadeOut();
                    }, 10000);

                    grecaptcha.ready(function () {
                        grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY') }}', { action: 'appointment' }).then(function (token) {
                            var formData = {
                                doctor_id: $('#doctor_id').val(),
                                visit_date: $('#visit_date').val(),
                                hour: $('#hour').val(),
                                patient_name: $('#patient_name').val(),
                                birth_date: $('#birth_date').val(),
                                phone_number: $('#phone_number').val(),
                                email: $('#email').val(),
                                nik: $('#nik').val(),
                                payer_type: payer_type,
                                gender: $('#gender').val(),
                                business_partner_code: business_partner_code,
                                is_personal_payer: is_personal_payer,
                                tanpa_nik: $('#tanpa_nik').is(':checked') ? 1 : 0,
                                'g-recaptcha-response': token
                            };

                            $('.text-danger').text('');

                            axios.post('{{ route('frontpage.appointmentStore') }}', formData)
                                .then(function(response) {
                                    clearTimeout(enableTimeout);
                                    $submitButton.prop('disabled', false).text('Simpan');
                                    $('#loading-overlay').fadeOut();

                                    const res = response.data;
                                    const appointmentData = res.data;

                                    // ✅ PATCH: Show QRCode if already appointment to same poly
                                    if (
                                        res.response &&
                                        res.response.Status &&
                                        res.response.Status.includes('FAILED (102)') &&
                                        res.response.Remarks &&
                                        res.response.Remarks.includes('sudah memiliki perjanjian')
                                    ) {
                                        const remarks = res.response.Remarks;
                                        const apptNo = appointmentData?.appointmentno || appointmentData?.medinfras_appointment_no || '-';
                                        const queueNo = appointmentData?.queue_no ?? '-';

                                        // ✅ PATCH: Handle visit_hour jika berupa string biasa
                                        let visitHour = appointmentData?.visit_hour;
                                        let visitHourLabel = '-';
                                        if (typeof visitHour === 'string') {
                                            visitHourLabel = visitHour;
                                        } else if (typeof visitHour === 'object' && visitHour?.label) {
                                            visitHourLabel = visitHour.label;
                                        }

                                        let qrcodeText =
                                            (apptNo ? `Appointment No: ${apptNo}\n` : '') +
                                            (queueNo ? `No Antrian: ${queueNo}\n` : '') +
                                            `Pasien: ${appointmentData?.patient_name ?? '-'}\n` +
                                            `Dokter: ${appointmentData?.doctor_name ?? '-'}\n` +
                                            `Tanggal: ${appointmentData?.visit_date ?? '-'}\n` +
                                            `Jam: ${visitHourLabel}\n` +
                                            `No. Rekam Medis (MRN): ${appointmentData?.mrn && appointmentData?.mrn !== '' ? appointmentData.mrn : '-'}\n` +
                                            `Medical No: ${appointmentData?.medicalno ?? '-'}`;

                                        Swal.fire({
                                            title: 'Data Perjanjian Ditemukan',
                                            html: `
                                                <div style="font-size: 1.05em; margin-bottom: 10px;">
                                                    Anda sudah terdaftar ke poli dan dokter yang sama.<br>
                                                    Screenshot QR Code & tunjukkan ke petugas RS.
                                                </div>
                                                <div id="qrcode" style="text-align:center; margin-top: 10px;"></div>
                                            `,
                                            icon: 'info',
                                            confirmButtonText: 'OK',
                                            didOpen: function() {
                                                QRCode.toDataURL(qrcodeText, function (err, url) {
                                                    if (!err) {
                                                        document.getElementById('qrcode').innerHTML = `<img src="${url}" alt="QR Code" style="max-width:200px;" />`;
                                                    }
                                                });
                                            }
                                        }).then(function() {
                                            window.location.reload();
                                        });

                                        return;
                                    }

                                    // ✅ PATCH: case nomor kartu sudah digunakan
                                    if (
                                        res.response &&
                                        res.response.Status &&
                                        res.response.Status.includes('FAILED (102)') &&
                                        res.response.Remarks &&
                                        res.response.Remarks.includes('Nomor Kartu Sudah Digunakan')
                                    ) {
                                        const remarks = res.response.Remarks;
                                        const apptNo = appointmentData?.appointmentno || appointmentData?.medinfras_appointment_no || '-';
                                        const queueNo = appointmentData?.queue_no ?? '-';

                                        let visitHourLabel = '-';
                                        let visitHour = appointmentData?.visit_hour;
                                        if (typeof visitHour === 'string') {
                                            visitHourLabel = visitHour;
                                        } else if (typeof visitHour === 'object' && visitHour?.label) {
                                            visitHourLabel = visitHour.label;
                                        }

                                        Swal.fire({
                                            title: 'Data Pasien Sudah Terdaftar',
                                            html: `
                                                <div style="font-size: 1.05em; margin-bottom: 10px;">
                                                    ${remarks}
                                                </div>
                                            `,
                                            icon: 'info',
                                            confirmButtonText: 'OK'
                                        }).then(function() {
                                            window.location.reload();
                                        });

                                        return;
                                    }

                                    if (
                                        (res.status === true || res.status === 'success') &&
                                        appointmentData &&
                                        (appointmentData.appointmentno || appointmentData.medinfras_appointment_no)
                                    ) {
                                        let visitHourLabel = '-';
                                        let visitHour = appointmentData.visit_hour;
                                        if (typeof visitHour === 'string') {
                                            try { visitHour = JSON.parse(visitHour); } catch (e) {}
                                        }
                                        visitHourLabel = visitHour && visitHour.label ? visitHour.label : (visitHour ?? '-');

                                        let apptNo = appointmentData.appointmentno || appointmentData.medinfras_appointment_no;
                                        let queueNo = appointmentData.queue_no ?? null;

                                        let footerText = (typeof window.appointmentModalFooterText !== 'undefined' && window.appointmentModalFooterText)
                                            ? window.appointmentModalFooterText
                                            : 'Screenshot QR Code & tunjukkan ke petugas RS.';

                                        let extra = `
                                            <div style="
                                                margin: 16px auto 0 auto;
                                                text-align: center;
                                                background: rgba(244,133,124,0.92);
                                                border-radius: 18px;
                                                padding: 18px 20px 13px 20px;
                                                box-shadow: 0 2px 14px 0 rgba(244,133,124,0.09);
                                                font-size: 1.05em;
                                                display: flex;
                                                flex-direction: column;
                                                align-items: center;
                                            ">
                                                <div style="margin-bottom: 2px;">
                                                    <span style="font-weight: 600; letter-spacing: 0.5px; font-size: 1.10em; color: #fff;">Appointment No:</span>
                                                </div>
                                                <div style="
                                                    margin-bottom: 6px;
                                                    margin-top: 0;
                                                    color: #fff;
                                                    font-size: 1.28em;
                                                    font-weight: bold;
                                                    word-break: break-all;
                                                    letter-spacing: 1px;
                                                    line-height: 1.18;
                                                ">
                                                    ${apptNo}
                                                </div>
                                                ${
                                                    queueNo
                                                        ? `<div style="
                                                                margin-bottom: 7px;
                                                                margin-top: 0;
                                                                color: #fff;
                                                                background: rgba(255,255,255,0.15);
                                                                border-radius: 10px;
                                                                font-size: 1.02em;
                                                                font-weight: 600;
                                                                padding: 5px 14px;
                                                                display: inline-block;
                                                            ">
                                                                No Antrian: <span style="font-weight:bold;letter-spacing:0.5px;">${queueNo}</span>
                                                        </div>`
                                                        : ''
                                                }
                                                <div style="color:#fff; font-size:0.97em; font-weight:400; margin-top: 2px;">
                                                    ${footerText}
                                                </div>
                                            </div>
                                        `;

                                        let qrcodeText =
                                            (apptNo ? `Appointment No: ${apptNo}\n` : '') +
                                            (queueNo ? `No Antrian: ${queueNo}\n` : '') +
                                            `Pasien: ${appointmentData.patient_name}\n` +
                                            `Dokter: ${appointmentData.doctor_name}\n` +
                                            `Tanggal: ${appointmentData.visit_date}\n` +
                                            `Jam: ${visitHourLabel}\n` +
                                            `No. Rekam Medis (MRN): ${appointmentData.mrn ?? '-'}\n` +
                                            `Medical No: ${appointmentData.medicalno ?? '-'}`;

                                        Swal.fire({
                                            title: 'Berhasil!',
                                            html: `<div id="qrcode" style="text-align:center; margin-top: 10px;"></div>
                                                <div>${extra}</div>`,
                                            icon: 'success',
                                            confirmButtonText: 'OK',
                                            didOpen: function() {
                                                QRCode.toDataURL(qrcodeText, function (err, url) {
                                                    if (!err) {
                                                        document.getElementById('qrcode').innerHTML = `<img src="${url}" alt="QR Code" style="max-width:200px;" />`;
                                                    }
                                                });
                                            }
                                        }).then(function() {
                                            window.location.reload();
                                        });

                                        $('.form-wrapper')[0].reset();
                                        $('#doctor_id').val(null).trigger('change');
                                        $('#hour').html('<option value="">-- Pilih Jam --</option>');
                                        $('#gender').val('');
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal',
                                            html: (res && res.message) ? (Array.isArray(res.message) ? res.message.join('<br>') : res.message) : 'Sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.'
                                        }).then(function() {
                                            window.location.reload();
                                        });
                                    }
                                })
                                .catch(function(error) {
                                    clearTimeout(enableTimeout);
                                    $submitButton.prop('disabled', false).text('Simpan');
                                    $('#loading-overlay').fadeOut();

                                    let message = 'Sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.';
                                    let showSwal = true;

                                    if (error.response) {
                                        if (error.response.status === 422 && error.response.data.errors) {
                                            let errors = error.response.data.errors;
                                            $.each(errors, function(key, messages) {
                                                $(`.error-${key}`).text(messages[0]);
                                            });
                                            showSwal = false;
                                        }

                                        let resMsg = error.response.data.message;
                                        if (resMsg) {
                                            if (Array.isArray(resMsg)) {
                                                message = resMsg.join('<br>');
                                            } else if (typeof resMsg === 'string') {
                                                message = resMsg;
                                            }
                                        }
                                    } else if (error.message) {
                                        message = error.message;
                                    }

                                    if (showSwal) {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal',
                                            html: message
                                        }).then(function() {
                                            window.location.reload();
                                        });
                                    }
                                });
                        });
                    });
                }
            });
        });
    });

    $(function() {
        let availableDates = [];
        let leaveDates = [];
        let nationalHolidays = [];

        function fetchAvailableAndLeaveDates(doctorId) {
            $.ajax({
                url: "{{ url('/appointment/get-available-and-leave-dates') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    doctor_id: doctorId
                },
                success: function(response) {
                    availableDates = response.availableDates;
                    leaveDates = response.leaveDates;
                    nationalHolidays = response.nationalHolidays || [];
                    // console.log(availableDates);
                    // console.log(leaveDates);
                    $("#visit_date").datepicker("refresh");
                }
            });
        }

        function fetchAvailableDates(doctorId) {
            $.ajax({
                url: "{{ url('/appointment/get/available/dates') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    doctor_id: doctorId
                },
                success: function(response) {
                    availableDates = response.dates;
                    $("#visit_date").datepicker("refresh");
                }
            });
        }

        function isAvailable(date) {
            let d = $.datepicker.formatDate('yy-mm-dd', date);

            if (nationalHolidays.includes(d)) {
                return [false, "holiday-day", "Hari Libur Nasional"];
            }

            if (leaveDates.includes(d)) {
                return [true, "leave-day", "Cuti"];
            }

            if (availableDates.includes(d)) {
                return [true, "available-day", "Tersedia"];
            } else {
                return [false, "unavailable-day", "Tidak tersedia"];
            }
        }

        $("#doctor_id").change(function() {
            var doctorId = $(this).val();
            if (doctorId) {
                // fetchAvailableDates(doctorId);
                fetchAvailableAndLeaveDates(doctorId);
            }
        });

        $("#visit_date").datepicker({
            dateFormat: "yy-mm-dd",
            minDate: 0,
            beforeShowDay: isAvailable,
            onSelect: function(dateText) {
                $("#hour").empty();
                var doctorId = $("#doctor_id").val();
                if (!doctorId) {
                    alert('Pilih dokter dulu.');
                    return;
                }

                $.ajax({
                    url: "{{ url('/appointment/check/available/times') }}",
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        doctor_id: doctorId,
                        visit_date: dateText
                    },
                    success: function(response) {
                        if (response.available) {
                            $("#hour").append('<option value="">-- Pilih Jam --</option>');
                            $.each(response.times, function(index, item) {
                                // console.log(item)
                                // Gunakan value sebagai JSON string
                                let value = JSON.stringify({
                                    label: item.label,
                                    schedule_id: item.schedule_id
                                });
                                $("#hour").append('<option value=\'' + value + '\'>' + item.label + '</option>');
                            });
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }
        });

        $("#birth_date").datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: true,
            yearRange: "1900:2025",
            defaultDate: "-25y"
        });

        // === ADD ONLY: kunci pengetikan manual birth_date ===
        $("#birth_date").attr("readonly", true);
        $("#birth_date").on("keydown paste", function(e){ e.preventDefault(); });

        @if(isset($selectedDoctor))
            $('#doctor_id').val('{{ $selectedDoctor->id }}').trigger('change');
        @endif
    });
</script>
@endpush
