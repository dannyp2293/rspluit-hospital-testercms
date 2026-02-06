@extends('layouts.base-adminpage')
@section('title', 'Input MCU Pasien')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <form action="{{ route('mcu-records.store') }}" method="POST">
        @csrf

        {{-- DATA PASIEN --}}
        <div class="card mb-4">
            <div class="card-header"><strong>🧍 Data Pasien</strong></div>
            <div class="card-body row">
                <div class="form-group col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
                </div>
                <div class="form-group col-md-6">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik') }}">
                </div>
                <div class="form-group col-md-6">
                    <label>No. Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="form-group col-md-6">
                    <label>Jenis Kelamin</label>
                    <select name="gender" class="form-control select2">
                        <option value="">Pilih</option>
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Status Kawin</label>
                    <select name="marital_status" class="form-control select2">
                        <option value="">Pilih</option>
                        <option value="single">Single</option>
                        <option value="married">Menikah</option>
                        <option value="divorced">Cerai</option>
                        <option value="other">Lain-lain</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Tempat Lahir</label>
                    <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place') }}">
                </div>
                <div class="form-group col-md-6">
                    <label>Tanggal Lahir</label>
                    <input type="text" name="birth_date" class="form-control datepicker" value="{{ old('birth_date') }}">
                </div>
                <div class="form-group col-md-6">
                    <label>Agama</label>
                    <select name="religion" class="form-control select2">
                        <option value="">Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>
                <div class="form-group col-md-12">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                </div>
                <div class="form-group col-md-6">
                    <label>Provinsi</label>
                    <select name="province_id" id="province" class="form-control select2">
                        <option value="">Pilih Provinsi</option>
                        @foreach($provinces as $prov)
                        <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Kota / Kabupaten</label>
                    <select name="city_id" id="city" class="form-control select2"></select>
                </div>
                <div class="form-group col-md-6">
                    <label>Kecamatan</label>
                    <select name="district_id" id="district" class="form-control select2"></select>
                </div>
                <div class="form-group col-md-6">
                    <label>Kelurahan</label>
                    <select name="sub_district_id" id="sub_district" class="form-control select2"></select>
                </div>
            </div>
        </div>

        {{-- REKAM MCU --}}
        <div class="card mb-4">
            <div class="card-header"><strong>🩺 Rekam Medis MCU</strong></div>
            <div class="card-body">

                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Paket MCU</label>
                        <select name="mcu_package_id" class="form-control select2">
                            <option value="">Pilih Paket</option>
                            @foreach ($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Perusahaan (jika MCU dari PT)</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Tanggal Pemeriksaan</label>
                        <input type="text" name="examination_date" class="form-control datepicker">
                    </div>
                </div>

                <hr class="my-3">

                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea name="complaint" id="complaint" class="form-control">{{ old('complaint') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Riwayat Penyakit</label>
                    <textarea name="medical_history" id="medical_history" class="form-control">{{ old('medical_history') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Imunisasi</label>
                    <textarea name="immunization" id="immunization" class="form-control">{{ old('immunization') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Alergi</label>
                    <textarea name="allergy" id="allergy" class="form-control">{{ old('allergy') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Riwayat Penyakit Keluarga</label>
                    <textarea name="family_disease_history" id="family_disease_history" class="form-control">{{ old('family_disease_history') }}</textarea>
                </div>

                <div class="form-group col-md-12 mt-3">
                    <label><strong>Keadaan Tempat Kerja</strong></label>
                    @php
                    $environments = [
                    'fisika' => 'Fisika (panas, radiasi, kebisingan, getaran)',
                    'kimia' => 'Kimia (gas, uap, logam, debu)',
                    'biologi' => 'Biologi (nyamuk, infeksi)',
                    'ergonomi' => 'Ergonomi (angkat beban, berdiri lama)',
                    'duduk' => 'Duduk lama / pencahayaan kurang / gerakan berulang',
                    'psikososial' => 'Psikososial (kerja monoton, konflik)',
                    'narkoba' => 'Riwayat Penggunaan Narkoba'
                    ];
                    @endphp
                    @foreach ($environments as $key => $label)
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="work_environment[{{ $key }}]" value="1" id="env_{{ $key }}">
                        <label class="form-check-label" for="env_{{ $key }}">{{ $label }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="form-group col-md-12">
                    <label><strong>Kebiasaan</strong></label>
                    @php
                    $habits = [
                    'drug_use' => 'Obat-obatan',
                    'sport' => 'Olahraga',
                    'smoking' => 'Rokok',
                    'coffee' => 'Kopi',
                    'alcohol' => 'Alkohol',
                    'sleep_duration' => 'Lama Tidur',
                    'glasses' => 'Penggunaan Kacamata'
                    ];
                    @endphp
                    @foreach ($habits as $key => $label)
                    <div class="form-group">
                        <label>{{ $label }}</label>
                        <input type="text" name="habits[{{ $key }}]" class="form-control">

                        @if($key === 'drug_use')
                            <input type="text" name="habits[drug_use_since]" class="form-control mt-1" placeholder="Sejak kapan?">
                        @endif

                        @if($key === 'smoking')
                            <input type="text" name="habits[smoking_type]" class="form-control mt-1" placeholder="Jenis rokok">
                            <input type="text" name="habits[smoking_per_day]" class="form-control mt-1" placeholder="Batang per hari">
                            <input type="text" name="habits[smoking_since]" class="form-control mt-1" placeholder="Sejak kapan?">
                        @endif

                        @if($key === 'alcohol')
                            <input type="text" name="habits[alcohol_since]" class="form-control mt-1" placeholder="Sejak kapan?">
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- PEMERIKSAAN FISIK --}}
        <div class="card mb-4">
            <div class="card-header"><strong>🧪 Pemeriksaan Fisik</strong></div>
            <div class="card-body">

                {{-- 🔹 Ukuran Dasar --}}
                <h6 class="mb-3 text-primary">Ukuran Fisik</h6>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Berat Badan (kg)</label>
                        <input type="text" name="weight" class="form-control" value="{{ old('weight') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Tinggi Badan (cm)</label>
                        <input type="text" name="height" class="form-control" value="{{ old('height') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Index Massa Tubuh</label>
                        <input type="text" name="bmi" class="form-control" value="{{ old('bmi') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status Index Massa Tubuh</label>
                        <input type="text" name="bmi_status" class="form-control" value="{{ old('bmi_status') }}">
                    </div>
                </div>

                {{-- 🔹 Tanda Vital --}}
                <h6 class="mt-4 mb-3 text-primary">Tanda Vital</h6>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Tekanan Darah</label>
                        <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Denyut Nadi</label>
                        <input type="text" name="pulse" class="form-control" value="{{ old('pulse') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Pernafasan</label>
                        <input type="text" name="respiration_rate" class="form-control" value="{{ old('respiration_rate') }}">
                    </div>
                </div>

                {{-- 🔹 Penglihatan --}}
                <h6 class="mt-4 mb-3 text-primary">Pemeriksaan Mata</h6>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Mata Kanan</label>
                        <input type="text" name="eye_right" class="form-control" placeholder="Contoh: 6/9" value="{{ old('eye_right') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Mata Kiri</label>
                        <input type="text" name="eye_left" class="form-control" placeholder="Contoh: 6/9" value="{{ old('eye_left') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Buta Warna</label>
                        <select name="color_blind" class="form-control select2">
                            <option value="">Pilih</option>
                            <option value="no" {{ old('color_blind') == 'no' ? 'selected' : '' }}>Tidak</option>
                            <option value="yes" {{ old('color_blind') == 'yes' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Mata (Bagian Luar)</label>
                        <textarea name="eyes" class="form-control" rows="2" placeholder="Contoh: Tidak ada kelainan">{{ old('eyes') }}</textarea>
                    </div>
                </div>

                {{-- 🔹 Fisik --}}
                <h6 class="mt-4 mb-3 text-primary">Inspeksi Fisik</h6>
                <div class="row">
                    @foreach ([
                    'head' => 'Kepala',
                    'throat' => 'THT',
                    'teeth' => 'Mulut & Gigi',
                    'neck' => 'Leher',
                    'chest' => 'Dada',
                    'heart' => 'Jantung',
                    'lungs' => 'Paru-paru',
                    'abdomen' => 'Perut',
                    'genital' => 'Anogenital',
                    'extremities' => 'Extremitas',
                    'others' => 'Lain-lain'
                    ] as $field => $label)
                    <div class="form-group col-md-6">
                        <label>{{ $label }}</label>
                        <input type="text" name="{{ $field }}" class="form-control" value="{{ old(''.$field) }}">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>


        {{-- RINGKASAN DOKTER --}}
        <div class="card mb-4">
            <div class="card-header"><strong>📋 Ringkasan Dokter</strong></div>
            <div class="card-body row">
                <div class="form-group col-md-12">
                    <label>Diagnosa <small class="text-muted">(pisahkan dengan tanda koma, contoh: anemia, hipertensi)</small></label>
                    <textarea name="diagnoses" id="diagnoses" class="form-control">{{ old('diagnoses') }}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>Anjuran / Saran <small class="text-muted">(pisahkan dengan tanda koma, contoh: istirahat, diet rendah garam)</small></label>
                    <textarea name="suggestions" id="suggestions" class="form-control">{{ old('suggestions') }}</textarea>
                </div>
                <div class="form-group col-md-6">
                    <label>Dokter Pemeriksa</label>
                    <select name="doctor_id" class="form-control select2">
                        <option value="">Pilih Dokter</option>
                        @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mcu-records.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</section>
@endsection

@push('script-js')
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.full.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" /> --}}

<script>
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd'
        , autoclose: true
        , todayHighlight: true
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('immunization'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('medical_history'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('allergy'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('complaint'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('family_disease_history'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('diagnoses'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    CKEDITOR.ClassicEditor.create(document.getElementById('suggestions'), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'exportPDF', 'exportWord', '|'
                , 'findAndReplace', 'selectAll', '|'
                , 'heading', '|'
                , 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|'
                , 'bulletedList', 'numberedList', 'todoList', '|'
                , 'outdent', 'indent', '|'
                , 'undo', 'redo'
                , '-'
                , 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|'
                , 'alignment', 'ckbox', '|'
                , 'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|'
                , 'specialCharacters', 'horizontalLine', 'pageBreak', '|'
                , 'textPartLanguage', '|'
                , 'sourceEditing'
            ]
            , shouldNotGroupWhenFull: true
        },
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true
                , startIndex: true
                , reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [{
                    model: 'paragraph'
                    , title: 'Paragraph'
                    , class: 'ck-heading_paragraph'
                }
                , {
                    model: 'heading1'
                    , view: 'h1'
                    , title: 'Heading 1'
                    , class: 'ck-heading_heading1'
                }
                , {
                    model: 'heading2'
                    , view: 'h2'
                    , title: 'Heading 2'
                    , class: 'ck-heading_heading2'
                }
                , {
                    model: 'heading3'
                    , view: 'h3'
                    , title: 'Heading 3'
                    , class: 'ck-heading_heading3'
                }
                , {
                    model: 'heading4'
                    , view: 'h4'
                    , title: 'Heading 4'
                    , class: 'ck-heading_heading4'
                }
                , {
                    model: 'heading5'
                    , view: 'h5'
                    , title: 'Heading 5'
                    , class: 'ck-heading_heading5'
                }
                , {
                    model: 'heading6'
                    , view: 'h6'
                    , title: 'Heading 6'
                    , class: 'ck-heading_heading6'
                }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default'
                , 'Arial, Helvetica, sans-serif'
                , 'Courier New, Courier, monospace'
                , 'Georgia, serif'
                , 'Lucida Sans Unicode, Lucida Grande, sans-serif'
                , 'Tahoma, Geneva, sans-serif'
                , 'Times New Roman, Times, serif'
                , 'Trebuchet MS, Helvetica, sans-serif'
                , 'Verdana, Geneva, sans-serif'
            ]
            , supportAllValues: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [10, 12, 14, 'default', 18, 20, 22]
            , supportAllValues: true
        },
        // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
        // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
        htmlSupport: {
            allow: [{
                name: /.*/
                , attributes: true
                , classes: true
                , styles: true
            }]
        },
        // Be careful with enabling previews
        // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
        link: {
            decorators: {
                addTargetToExternalLinks: true
                , defaultProtocol: 'https://'
                , toggleDownloadable: {
                    mode: 'manual'
                    , label: 'Downloadable'
                    , attributes: {
                        download: 'file'
                    }
                }
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [{
                marker: '@'
                , feed: [
                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream'
                    , '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o'
                    , '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé'
                    , '@sugar', '@sweet', '@topping', '@wafer'
                ]
                , minimumCharacters: 1
            }]
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
            'AIAssistant',
            // 'Base64UploadAdapter',
            //  'CKBox',
            //  'CKFinder',
            //  'EasyImage',
            // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
            // Storing images as Base64 is usually a very bad idea.
            // Replace it on production website with other solutions:
            // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
            // 'Base64UploadAdapter',
            'RealTimeCollaborativeComments'
            , 'RealTimeCollaborativeTrackChanges'
            , 'RealTimeCollaborativeRevisionHistory'
            , 'PresenceList'
            , 'Comments'
            , 'TrackChanges'
            , 'TrackChangesData'
            , 'RevisionHistory'
            , 'Pagination'
            , 'WProofreader',
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType.
            'MathType',
            // The following features are part of the Productivity Pack and require additional license.
            'SlashCommand'
            , 'Template'
            , 'DocumentOutline'
            , 'FormatPainter'
            , 'TableOfContents'
            , 'PasteFromOfficeEnhanced'
        ]
    });

    $('.select2').select2({
        width: '100%'
    });

    $('#province').change(function() {
        let id = $(this).val();
        $.get(`/cities/${id}`, function(data) {
            let html = '<option value="">Pilih Kota</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#city').html(html).trigger('change');
        });
    });

    $('#city').change(function() {
        let id = $(this).val();
        $.get(`/districts/${id}`, function(data) {
            let html = '<option value="">Pilih Kecamatan</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#district').html(html).trigger('change');
        });
    });

    $('#district').change(function() {
        let id = $(this).val();
        $.get(`/villages/${id}`, function(data) {
            let html = '<option value="">Pilih Kelurahan</option>';
            data.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            $('#sub_district').html(html).trigger('change');
        });
    });

</script>
@endpush
