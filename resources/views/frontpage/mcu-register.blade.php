@extends('layouts.base-frontpage')
@section('title', 'Isi Form MCU')
@push('style-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        padding-left: 1em;
        padding-bottom: 3.5em;
        background-color: #F5F7FA !important;
        border-radius: 10px !important;
        color: #555555 !important;
        border: 0 !important;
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
        background-position: calc(100% - 18px) 50% !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
    }

    .text-danger {
        font-size: 0.875em;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }
</style>
@endpush

@section('content')
<div class="container ptb-120">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <form id="mcu-registration-form" class="form-wrapper">
                @csrf

                <div id="step-1">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="fs-24 fw-extrabold text-title mb-20">Form Registrasi MCU</h3>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="full_name">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" id="full_name" class="form-control">
                                <span class="text-danger error-full_name"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="nik">NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" id="nik" class="form-control">
                                <span class="text-danger error-nik"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="phone">No HP <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control">
                                <span class="text-danger error-phone"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="birth_place">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="birth_place" id="birth_place" class="form-control">
                                <span class="text-danger error-birth_place"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="birth_date">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="birth_date" id="birth_date" class="form-control datepicker">
                                <span class="text-danger error-birth_date"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="gender">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-control select2">
                                    <option value="">Pilih</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                                <span class="text-danger error-gender"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="marital_status">Status Kawin</label>
                                <select name="marital_status" id="marital_status" class="form-control select2">
                                    <option value="">Pilih</option>
                                    <option value="single">Single</option>
                                    <option value="married">Menikah</option>
                                    <option value="divorced">Cerai</option>
                                    <option value="other">Lain-lain</option>
                                </select>
                                <span class="text-danger error-marital_status"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="religion">Agama</label>
                                <select name="religion" id="religion" class="form-control select2">
                                    <option value="">Pilih</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                                <span class="text-danger error-religion"></span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-25">
                                <label for="address">Alamat</label>
                                <textarea name="address" id="address" class="form-control" rows="2"></textarea>
                                <span class="text-danger error-address"></span>
                            </div>
                        </div>

                        {{-- Wilayah --}}
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="province">Provinsi</label>
                                <select name="province_id" id="province" class="form-control select2">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-province_id"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="city">Kota / Kabupaten</label>
                                <select name="city_id" id="city" class="form-control select2"></select>
                                <span class="text-danger error-city_id"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="district">Kecamatan</label>
                                <select name="district_id" id="district" class="form-control select2"></select>
                                <span class="text-danger error-district_id"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="village">Kelurahan</label>
                                <select name="village_id" id="village" class="form-control select2"></select>
                                <span class="text-danger error-village_id"></span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="mcu_package_id">Paket MCU</label>
                                <select name="mcu_package_id" id="mcu_package_id" class="form-control select2">
                                    <option value="">Pilih Paket</option>
                                    @foreach($packages as $pkg)
                                        <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-mcu_package_id"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-25">
                                <label for="company_id">Perusahaan</label>
                                <select name="company_id" id="company_id" class="form-control select2">
                                    <option value="">-- Pilih --</option>
                                    @foreach($companies as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger error-company_id"></span>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="button" class="btn style-two w-100 d-block font-secondary fw-bold position-relative z-1 round-10 next-step">
                                <span>Lanjut ke Step 2
                                    <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-left">
                                </span>
                                <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                            </button>
                        </div>
                    </div>
                </div>
                {{-- STEP 2 --}}
                {{-- ===================== STEP 2 START ===================== --}}
                <div id="step-2" style="display:none;">
                    <input type="hidden" name="mcu_patient_id" id="mcu_patient_id">

                    <h4 class="fw-bold text-title mb-3">Riwayat Kesehatan</h4>

                    {{-- Female only --}}
                    <div class="female-only" style="display:none;">
                        <div class="form-group mb-3">
                            <label>Apakah Anda sedang haid?</label>
                            <select name="is_menstruating" class="form-control">
                                <option value="">Pilih</option>
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label>Apakah Anda sedang hamil?</label>
                            <select name="is_pregnant" class="form-control toggle-select" data-target="#pregnancy_age_wrap">
                                <option value="">Pilih</option>
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>
                        </div>

                        <div id="pregnancy_age_wrap" class="form-group mb-3 d-none">
                            <label>Jika hamil, umur kehamilan saat ini</label>
                            <input type="text" name="pregnancy_age" class="form-control" placeholder="contoh: 12 minggu">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda memakai kacamata?</label>
                        <select name="wears_glasses" class="form-control">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda pernah menggunakan narkoba?</label>
                        <select name="used_drugs" class="form-control">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>

                    {{-- Lifestyle toggles --}}
                    <div class="form-group mb-3">
                        <label>Apakah Anda berolahraga?</label>
                        <select name="exercises" class="form-control toggle-select" data-target="#exercise_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="exercise_wrap" class="mt-2 d-none">
                            <label>Berapa kali seminggu?</label>
                            <input type="number" name="exercise_frequency" class="form-control" placeholder="Isi dengan angka">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda merokok?</label>
                        <select name="is_smoking" class="form-control toggle-select mb-2" data-target="#smoking_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="smoking_wrap" class="mt-2 d-none">
                            <label>Berapa batang / hari?</label>
                            <input type="number" name="smoking_per_day" class="form-control" placeholder="Isi dengan angka">

                            <label>Kategori Perokok</label>
                            <select name="smoking_level" class="form-control mb-2">
                                <option value="">Pilih</option>
                                <option value="ringan">Ringan (&lt;=5 batang/hari)</option>
                                <option value="sedang">Sedang (6–15 batang/hari)</option>
                                <option value="berat">Berat (&gt;15 batang/hari)</option>
                            </select>

                            <label>Jenis Rokok</label>
                            <input type="text" name="smoking_type" class="form-control mb-2" placeholder="contoh: Kretek, Filter, Vape">

                            <label>Merokok Sejak Kapan?</label>
                            <input type="text" name="smoking_since" class="form-control" placeholder="contoh: 2015 atau umur 20 tahun">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda minum kopi?</label>
                        <select name="drinks_coffee" class="form-control toggle-select" data-target="#coffee_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="coffee_wrap" class="mt-2 d-none">
                            <label>Berapa gelas / hari?</label>
                            <input type="number" name="coffee_per_day" class="form-control" placeholder="Isi dengan angka">
                        </div>
                    </div>

                                    <div class="form-group mb-3">
                    <label>Apakah Anda minum alkohol?</label>
                    <select name="drinks_alcohol" class="form-control toggle-select" data-target="#alcohol_wrap">
                        <option value="">Pilih</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>

                    <div id="alcohol_wrap" class="mt-2 d-none">
                        <label>Ceritakan kebiasaan minum alkohol Anda</label>
                        <textarea
                        name="alcohol_per_day"
                        class="form-control"
                        rows="4"
                        placeholder="Contoh: jarang, sekitar 1 gelas saat hujan atau acara tertentu"></textarea>

                    </div>
                </div>


                    <div class="form-group mb-3">
                        <label>Berapa lama Anda tidur setiap hari?</label>
                        <input type="text" name="sleep_hours" class="form-control" placeholder="contoh: 7 jam per hari">
                    </div>

                    {{-- Medical history --}}
                    <div class="form-group mb-3">
                        <label>Apakah Anda pernah dirawat karena sakit?</label>
                        <select name="was_hospitalized" class="form-control toggle-select" data-target="#hospitalized_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="hospitalized_wrap" class="mt-2 d-none">
                            <label>Karena apa?</label>
                            <input type="text" name="hospitalization_reason" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda mengkonsumsi obat rutin?</label>
                        <select name="takes_medicine_regularly" class="form-control toggle-select" data-target="#medicine_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="medicine_wrap" class="mt-2 d-none">
                            <label>Nama obat</label>
                            <input type="text" name="medicine_name" class="form-control mb-2">

                            <label>Sejak kapan mengkonsumsi obatnya</label>
                            <input type="text" name="medicine_since" class="form-control" placeholder="contoh: 2020 atau umur 25 tahun">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Apakah Anda pernah operasi?</label>
                        <select name="had_surgery" class="form-control toggle-select" data-target="#surgery_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="surgery_wrap" class="mt-2 d-none">
                            <label>Kapan operasinya?</label>
                            <input type="text" name="surgery_date" class="form-control mb-2" placeholder="contoh: tahun 2015 atau umur 30 tahun">
                            <label>Operasi apa?</label>
                            <input type="text" name="surgery_detail" class="form-control">
                        </div>
                    </div>

                    {{-- Family history --}}
                    <div class="form-group mb-3">
                        <label>Riwayat penyakit keluarga (Ibu)?</label>
                        <select name="family_history_mother" class="form-control toggle-select" data-target="#mother_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="mother_wrap" class="mt-2 d-none">
                            <label>Penyakit</label>
                            <input type="text" name="mother_disease" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Riwayat penyakit keluarga (Ayah)?</label>
                        <select name="family_history_father" class="form-control toggle-select" data-target="#father_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="father_wrap" class="mt-2 d-none">
                            <label>Penyakit</label>
                            <input type="text" name="father_disease" class="form-control">
                        </div>
                    </div>

                    {{-- Current & allergy --}}
                    <div class="form-group mb-3">
                        <label>Apakah Anda memiliki keluhan kesehatan saat ini?</label>
                        <select name="currently_sick" class="form-control toggle-select" data-target="#complaint_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="complaint_wrap" class="mt-2 d-none">
                            <label>Keluhannya apa?</label>
                            <input type="text" name="current_complaint" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Adakah Riwayat Alergi?</label>
                        <select name="has_allergy" class="form-control toggle-select" data-target="#allergy_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                        <div id="allergy_wrap" class="mt-2 d-none">
                            <label>Alergi apa?</label>
                            <input type="text" name="allergy_detail" class="form-control" placeholder="Alergi Obat, Makanan dll">
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Riwayat Imunisasi</label>
                        <textarea name="immunization_history" rows="2" class="form-control"
                                placeholder="contoh: Tetanus, Hepatitis B"></textarea>
                    </div>

                    <button type="submit" class="btn style-two w-100 d-block font-secondary fw-bold position-relative z-1 round-10 submit-button-step2">
                        <span>Simpan & Selesai
                            <img src="{{ asset('assets/frontpage/img/icons/right-arrow-white.svg') }}" alt="Icon" class="transition icon-right">
                        </span>
                    </button>
                </div>
                {{-- ===================== STEP 2 END ===================== --}}
            </form>
        </div>
    </div>
</div>
@endsection

@push('script-js')
<script src="{{ asset('assets/frontpage/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/frontpage/js/axios.min.js') }}"></script>
<script src="{{ asset('assets/frontpage/js/sweetalert2@11.js') }}"></script>
<script>
$(function () {
    $('.select2').select2({ width: '100%' });

    // Datepicker untuk Tanggal Lahir dan Tanggal Operasi
    $('#birth_date').datepicker({
        dateFormat: "yy-mm-dd",
        changeMonth: true,
        changeYear: true,
        yearRange: "1900:2035",
        defaultDate: "-25y"
    });

    // Load wilayah dinamis
    $('#province').change(function () {
        let id = $(this).val();
        $.get(`/cities/${id}`, function (data) {
            let html = '<option value="">Pilih Kota</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#city').html(html).trigger('change');
            $('#district, #sub_district').html('').trigger('change');
        });
    });

    $('#city').change(function () {
        let id = $(this).val();
        $.get(`/districts/${id}`, function (data) {
            let html = '<option value="">Pilih Kecamatan</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#district').html(html).trigger('change');
            $('#sub_district').html('').trigger('change');
        });
    });

    $('#district').change(function () {
        let id = $(this).val();
        $.get(`/villages/${id}`, function (data) {
            let html = '<option value="">Pilih Kelurahan</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#village').html(html).trigger('change');
        });
    });

    // Toggle form haid/hamil khusus female
    function toggleFemaleSection() {
        const g = $('#gender').val();
        if (g === 'female') $('.female-only').show();
        else $('.female-only').hide();
    }
    toggleFemaleSection();
    $('#gender').on('change', toggleFemaleSection);

    // Step 1 -> Step 2
    $('.next-step').click(function () {
        $('.form-control').removeClass('is-invalid');
        $('.text-danger').text('');

        const formData = new FormData($('#mcu-registration-form')[0]);

        axios.post("{{ route('frontpage.mcu-register.store') }}", formData)
            .then(res => {
                $('#mcu_patient_id').val(res.data.data.id);
                $('#step-1').hide();
                $('#step-2').show();
                window.scrollTo(0, 0);
            })
            .catch(err => {
                if (err.response?.status === 422) {
                    let errors = err.response.data.errors;
                    Object.keys(errors).forEach(function (key) {
                        $(`[name="${key}"]`).addClass('is-invalid');
                        $(`.error-${key}`).text(errors[key][0]);
                    });
                } else {
                    Swal.fire('Error', err.response?.data?.message || 'Gagal menyimpan data.', 'error');
                }
            });
    });

    // Submit Step 2
    $('.submit-button-step2').click(function (e) {
        e.preventDefault();
        const formData = new FormData($('#mcu-registration-form')[0]);

        axios.post("{{ route('frontpage.mcu-register.step2') }}", formData)
            .then(res => {
                Swal.fire('Sukses', res.data.message, 'success').then(() => {
                    window.location.href = "{{ route('frontpage.mcu-register') }}";
                });
            })
            .catch(err => {
                Swal.fire('Error', err.response?.data?.message || 'Gagal menyimpan data.', 'error');
            });
    });

    // Generic toggle untuk semua select yang punya data-target
    $(document).on('change', '.toggle-select', function () {
        const target = $(this).data('target');
        if ($(this).val() === '1') {
            $(target).removeClass('d-none');
        } else {
            $(target).addClass('d-none');
            $(`${target} input, ${target} textarea`).val('');
        }
    });
});
</script>
@endpush

