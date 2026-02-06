@extends('layouts.base-adminpage')
@section('title', 'MCU Records')

@push('style-css')
<style>
  .modal .form-label{font-weight:600;}
  .modal .form-control{height:42px;}
  .fieldset-title{font-weight:700;margin:18px 0 8px;}
  .select2-container--default .select2-selection--single{height:42px;padding:6px 10px;}
  .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:28px}
  .select2-container--default .select2-selection--single .select2-selection__arrow{height:42px}

  /* collapse fallback */
  .collapse:not(.show){display:none;}
  .collapse.show{display:block;}

  /* Card preview */
  .nurse-preview-card{background:#f8f9fa;border:1px solid #e9ecef;border-radius:.75rem;}
  .nurse-preview-header{padding-bottom:.25rem;border-bottom:1px dashed #dee2e6;}
  .nurse-preview-header a{cursor:pointer;}

  /* Vital compact */
  .np-vital{margin-bottom:.5rem;}
  .np-vital-title{font-weight:600;font-size:.875rem;color:#495057;margin-bottom:.35rem;}
  .np-vital-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap:.5rem;
  }
  .np-vital-item{
    display:flex;align-items:center;gap:.5rem;
    background:#fff;border:1px solid #e9ecef;border-radius:.5rem;
    padding:.4rem .55rem;min-height:38px;
  }
  .np-vital-icon{
    display:inline-flex;align-items:center;justify-content:center;
    width:24px;height:24px;border-radius:50%;
    background:#f8f9fa;border:1px solid #e9ecef;font-size:14px;flex:0 0 24px;
  }
  .np-vital-text{display:flex;flex-direction:column;min-width:0;}
  .np-vital-label{color:#6c757d;font-size:.78rem;line-height:1;}
  .np-vital-value{font-weight:600;font-size:.9rem;line-height:1.1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .np-bmi-chip{display:inline-flex;align-items:center;gap:.4rem;}
  .np-bmi-badge{background:#fff;border:1px solid #e9ecef;border-radius:999px;padding:.125rem .5rem;font-weight:600;}

  /* Phys compact (ikon + grid) */
  .np-phys{margin-top:.25rem;}
  .np-phys-title{font-weight:600;font-size:.875rem;color:#495057;margin-bottom:.35rem;}
  .np-phys-grid{display:grid;grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));gap:.5rem;}
  .np-phys-item{
    display:flex;align-items:center;gap:.5rem;
    background:#fff;border:1px solid #e9ecef;border-radius:.5rem;
    padding:.4rem .55rem;min-height:38px;
  }
  .np-phys-icon{
    display:inline-flex;align-items:center;justify-content:center;
    width:24px;height:24px;border-radius:50%;
    background:#f8f9fa;border:1px solid #e9ecef;font-size:14px;flex:0 0 24px;
  }
  .np-phys-text{display:flex;flex-direction:column;min-width:0;}
  .np-phys-label{color:#6c757d;font-size:.78rem;line-height:1;}
  .np-phys-value{font-weight:600;font-size:.86rem;line-height:1.1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

  /* Grid kecil & icon label untuk form tambahan (Step 1) */
  .fx-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media (max-width:576px){.fx-grid-2{grid-template-columns:1fr}}
  .fx-item .form-label{display:flex;align-items:center;gap:.5rem}
  .fx-ico{
    display:inline-flex;align-items:center;justify-content:center;
    width:22px;height:22px;border-radius:999px;border:1px solid #e9ecef;background:#f8f9fa;font-size:12px
  }

  .page-header{display:flex;align-items:center;gap:12px;margin-bottom:8px}
  .page-header .ph-icon{
    width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;
    border-radius:10px;background:#eef6ff;border:1px solid #dce8f9;font-size:18px
  }
  .page-header h4{margin:0;font-weight:700;letter-spacing:.2px}
  .page-header-divider{height:1px;background:#e9ecef;margin:8px 0 16px}

  /* ==== FIX Select2 in modal (anti "melayang") ==== */
  #modalStep2 .modal-body{ position: relative; }
  #modalStep2 .select2-container{ width:100% !important;}
  .select2-container--open{ z-index:2055 !important; }
  .select2-dropdown{ z-index:2055 !important; }

  /* ===== Accordion Riwayat (per tanggal) ===== */
  .hist-acc{display:flex;flex-direction:column;gap:.5rem}
  .hist-item{
    border:1px solid #e9ecef;border-radius:.75rem;background:#f8f9fa;
    overflow:hidden;
  }
  .hist-head{
    display:flex;align-items:center;gap:.75rem;
    justify-content:space-between;flex-wrap:wrap;
    padding:.85rem 1rem;border-bottom:1px dashed #e6e8eb;
  }
  .hist-title{font-weight:700;color:#5a6775;letter-spacing:.2px}
  .hist-meta{color:#8a93a2;font-weight:600}
  .hist-toggle{color:#6c63ff;font-weight:700;text-decoration:none;cursor:pointer}
  .hist-toggle:hover{opacity:.9;text-decoration:underline}
  .hist-body{display:none;background:#fff;padding:.85rem 1rem}
  .hist-item.open .hist-body{display:block}
  .hist-body .small{font-size:.875rem}

  /* Chips kecil */
  .chip{display:inline-block;padding:.2rem .6rem;border:1px solid #e9ecef;border-radius:999px;background:#fff;margin:.125rem .25rem .125rem 0;font-size:.85rem}

  /* ==== FIX Datepicker transparan ==== */
  .ui-datepicker {
      background: #fff !important;   /* kasih background solid putih */
      border: 1px solid #ccc !important;
      border-radius: .5rem !important;
      padding: .5rem !important;
      z-index: 3000 !important;      /* biar selalu di atas modal */
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .ui-datepicker td a {
      color: #212529 !important;
      text-decoration: none !important;
  }
  .ui-datepicker td a:hover {
      background: #0d6efd !important;
      color: #fff !important;
      border-radius: .25rem;
  }

  /* Lebarin khusus modal Step 1 */
    #modalStep1 .modal-dialog {
        max-width: 90% !important;   /* atau coba 95% */
        width: 90% !important;       /* biar fix */
    }

    /* === FIX khusus baris Rokok & Kopi === */
    .row.mt-3:has(select[name="is_smoking"]) {
        display: flex;
        align-items: flex-end;
    }

    .row.mt-3:has(select[name="is_smoking"]) .col-md-6 {
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    /* Biar label “Kopi” sejajar dengan dropdown rokok */
    .row.mt-3:has(select[name="is_smoking"]) .col-md-6:nth-child(2) label.form-label {
        margin-bottom: 8px;
    }

    /* Konsisten jarak antar elemen */
    .row.mt-3:has(select[name="is_smoking"]) .col-md-6 select,
    .row.mt-3:has(select[name="is_smoking"]) .col-md-6 input {
        margin-top: 4px;
    }

    /* Responsive stack */
    @media (max-width: 768px) {
        .row.mt-3:has(select[name="is_smoking"]) {
            flex-direction: column;
        }
    }

    fieldset.habit-group {
      border: 1px solid #dee2e6;
      border-radius: .5rem;
      padding: 1rem 1.25rem;
      margin-bottom: 1.5rem;
      /* background: #f8f9fa; */
    }

    fieldset.habit-group legend {
        font-weight: 700;
        /* color: #0d6efd; */
        font-size: 1rem;
        padding: 0 .5rem;
        width: auto;
        margin-bottom: .75rem;
    }

    .habit-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1rem 2rem;
    }

    /* 💅 Styling Fieldset Kebiasaan */
    fieldset.habit-group {
        /* border: 1px solid #dee2e6; */
        border-radius: .5rem;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        /* background: #f8f9fa; */
    }

    fieldset.habit-group legend {
        font-weight: 700;
        /* color: #0d6efd; */
        font-size: 1rem;
        padding: 0 .5rem;
        width: auto;
        margin-bottom: .75rem;
    }

    .habit-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1rem 2rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="page-header">
        <div class="ph-icon">📋</div>
        <h4>Data Pasien MCU</h4>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3 gap-2">
                <input type="text" id="from_date" class="form-control mr-1" style="width:200px" placeholder="Dari tanggal">
                <input type="text" id="to_date" class="form-control mr-1" style="width:200px" placeholder="Sampai tanggal">
                <a href="#" class="btn btn-success btn-sm text-white" id="btnExportExcel">Export Excel</a>
            </div>

            <table class="table table-bordered" id="mcuPatientTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pasien</th>
                        <th>No HP</th>
                        <th>Tanggal Lahir</th>
                        <th>Paket MCU</th>
                        <th>Perusahaan</th>
                        <th>Tanggal Registrasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

{{-- Modal STEP 1: Pemeriksaan Awal --}}
<div class="modal fade" id="modalStep1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formStep1">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">Step 1 : Pemeriksaan awal</h5>
                    {{-- BS4 close button --}}
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                      <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="mcu_patient_id" id="step1_mcu_patient_id">

                    {{-- RINGKASAN DARI STEP 2 (otomatis muncul) --}}
                    {{-- <div class="mb-3 p-3 border rounded nurse-preview-card">
                        <div class="d-flex justify-content-between align-items-center nurse-preview-header">
                            <strong>Riwayat Kesehatan Pasien</strong>
                            <a id="toggleStep2Preview"
                            class="text-decoration-underline small"
                            href="#collapseStep2Preview"
                            role="button"
                            aria-expanded="true"
                            aria-controls="collapseStep2Preview">
                            Sembunyikan
                            </a>
                        </div>
                        <div class="collapse show mt-2" id="collapseStep2Preview">
                            <div id="step2HealthPreview">
                            <div class="text-muted small">Memuat data Step 2...</div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- DATA UMUM --}}
                    <h6 class="mt-2 fw-bold text-primary">📋 Data Pemeriksaan Umum (Awal)</h6>
                    <hr class="mt-1 mb-3">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pemeriksaan</label>
                        <input type="text" id="step1_exam_date" name="examination_date" class="form-control" autocomplete="off" required>
                    </div>

                    {{-- TANDA VITAL --}}
                    <h6 class="mt-4 fw-bold text-primary">❤️ Tanda Vital (Vital Sign)</h6>
                    <hr class="mt-1 mb-3">
                    <div class="mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="weight" id="step1_weight" class="form-control bmi-src">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" name="height" id="step1_height" class="form-control bmi-src">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nadi (Kali Per Menit)</label>
                                <input type="number" name="pulse" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Ritme Nadi</label>
                                <select name="pulse_rhythm" class="form-control">
                                    <option value="">Pilih</option>
                                    <option value="regular">Teratur</option>
                                    <option value="irregular">Tidak Teratur</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Laju Pernafasan (Kali Per Menit)</label>
                        <input type="number" name="respiration_rate" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tekanan Darah (mmHg)</label>
                        <input type="text" name="blood_pressure" class="form-control" placeholder="120/80">
                    </div>

                    {{-- BMI --}}
                    <h6 class="mt-4 fw-bold text-primary">⚖️ Indeks Massa Tubuh (BMI)</h6>
                    <hr class="mt-1 mb-3">
                    <div class="mb-3">
                        <label class="form-label">BMI (kg/m²)</label>
                        <input type="text" name="bmi" id="step1_bmi" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status BMI</label>
                        <input type="text" name="bmi_status" id="step1_bmi_status" class="form-control" readonly>
                    </div>

                    {{-- RIWAYAT KESEHATAN --}}
                    <h6 class="mt-4 fw-bold text-primary">🩹 Riwayat & Kondisi Kesehatan Umum</h6>
                    <hr class="mt-1 mb-3">

                    <fieldset class="habit-group">
                        <div class="mb-3">
                            <label class="form-label">Keluhan</label>
                            <textarea name="current_complaint" class="form-control" rows="2" placeholder="Keluhan utama pasien..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Riwayat Penyakit</label>
                            <textarea name="medical_history" class="form-control" rows="3" placeholder="Riwayat penyakit terdahulu / perawatan..." style="height: 7em;"></textarea>
                        </div>

                        <div class="fx-grid-2">
                            <div class="fx-item">
                            <label class="form-label">Imunisasi / Vaksin</label>
                            <textarea name="immunization" class="form-control" rows="2" placeholder="Contoh: Dasar, Sinovac 1x..."></textarea>
                            </div>
                            <div class="fx-item">
                            <label class="form-label">Alergi</label>
                            <textarea name="allergy" class="form-control" rows="2" placeholder="Contoh: Debu, udara dingin..."></textarea>
                            </div>
                        </div>
                    </fieldset>

                    <!-- 💊 OBAT -->
                    <h6 class="mt-4 fw-bold text-primary">💊 Konsumsi Obat & Aktivitas Fisik</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Apakah Anda mengkonsumsi obat rutin?</label>
                                <select name="takes_medicine_regularly" class="form-control toggle-select" data-target="#medicine_wrap">
                                    <option value="">Pilih</option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <div id="medicine_wrap" class="mt-2 d-none">
                                    <label class="form-label">Nama obat</label>
                                    <input type="text" name="medicine_name" class="form-control mb-2">
                                    <label class="form-label">Sejak kapan mengkonsumsi obatnya</label>
                                    <input type="text" name="medicine_since" class="form-control" placeholder="contoh: 2020 atau umur 25 tahun">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Olahraga</label>
                                <select name="exercises" class="form-select" id="exercises_select">
                                    <option value="">- Pilih -</option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>

                                <div class="mt-2 d-none" id="exercise_frequency_wrap">
                                    <label class="form-label">Frekuensi (x/minggu)</label>
                                    <input type="text" class="form-control" name="exercise_frequency" placeholder="contoh: 2">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <!-- 🚬 ROKOK & ☕ KOPI -->
                    <h6 class="mt-4 fw-bold text-primary">🚬 Kebiasaan Merokok (Rokok)</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <div class="habit-grid-2">
                            <div>
                                <label class="form-label">Apakah anda merokok?</label>
                                <select name="is_smoking" class="form-control toggle-select" data-target="#smoking_wrap">
                                    <option value="">Pilih</option>
                                    <option value="1">Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                <div id="smoking_wrap" class="mt-2 d-none">
                                    <label class="form-label">Berapa batang / hari?</label>
                                    <input type="number" name="smoking_per_day" class="form-control mb-2">
                                    <label class="form-label">Kategori Perokok</label>
                                    <select name="smoking_level" class="form-control mb-2">
                                        <option value="">Pilih</option>
                                        <option value="ringan">Ringan (≤5 batang/hari)</option>
                                        <option value="sedang">Sedang (6–15 batang/hari)</option>
                                        <option value="berat">Berat (>15 batang/hari)</option>
                                    </select>
                                    <label class="form-label">Jenis Rokok</label>
                                    <input type="text" name="smoking_type" class="form-control mb-2" placeholder="contoh: Kretek, Filter, Vape">
                                    <label class="form-label">Merokok Sejak Kapan?</label>
                                    <input type="text" name="smoking_since" class="form-control" placeholder="contoh: 2015 atau umur 20 tahun">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <!-- KOPI -->
                    <h6 class="mt-4 fw-bold text-primary">☕ Konsumsi Kopi Harian</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <div class="habit-grid-2">
                            <div>
                                <label class="form-label">Apakah Anda minum kopi?</label><br>
                                <select name="drinks_coffee" class="form-select toggle-select" data-target="#coffee_wrap">
                                    <option value="">- Pilih -</option>
                                    <option value="yes">Ya</option>
                                    <option value="no">Tidak</option>
                                </select>
                                <div id="coffee_wrap" class="mt-2 d-none">
                                    <label class="form-label">Berapa gelas / hari?</label>
                                    <input type="number" name="coffee_per_day" class="form-control mb-2" placeholder="Isi dengan angka">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <!-- 🍺 ALKOHOL & 👓 KACAMATA -->
                    <h6 class="mt-4 fw-bold text-primary">🍺👓 Konsumsi Alkohol & Penggunaan Kacamata</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <div class="habit-grid-2">
                          <div class="form-group mb-3">
                        <label>Apakah Anda minum alkohol?</label>
                        <select name="drinks_alcohol"
                                class="form-control toggle-select"
                                data-target="#alcohol_wrap">
                            <option value="">Pilih</option>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>

                        <div id="alcohol_wrap" class="mt-2 d-none">
                            <label>Ceritakan kebiasaan minum alkohol Anda</label>
                            <textarea
                                name="alcohol_per_day"
                                class="form-control"
                                rows="3"
                                style="min-height: 140px;"
                                placeholder="Contoh: jarang, sekitar 1 gelas saat hujan atau acara tertentu">
                            </textarea>
                        </div>
                    </div>


                            <div>
                                <label class="form-label">Apakah Anda menggunakan kacamata?</label><br>
                                <select name="wears_glasses" class="form-select">
                                    <option value="">- Pilih -</option>
                                    <option value="yes">Ya</option>
                                    <option value="no">Tidak</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <!-- 😴 TIDUR -->
                    <h6 class="mt-4 fw-bold text-primary">😴 Pola Tidur Harian</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <label class="form-label">Lama Tidur</label>
                        <input type="text" name="sleep_hours" class="form-control" placeholder="Contoh: 8 jam/hari">
                    </fieldset>

                    <!-- 🏥 OPERASI -->
                    <h6 class="mt-4 fw-bold text-primary">🏥 Riwayat Tindakan Operasi</h6>
                    <hr class="mt-1 mb-3">
                    <fieldset class="habit-group">
                        <div class="habit-grid-2">
                            <div>
                                <label class="form-label">Apakah Anda pernah dioperasi?</label><br>
                                <select name="had_surgery" class="form-select toggle-select" data-target="#surgery_wrap">
                                    <option value="">- Pilih -</option>
                                    <option value="yes">Ya</option>
                                    <option value="no">Tidak</option>
                                </select>
                            </div>
                        </div>

                        <div id="surgery_wrap" class="mt-3 d-none">
                            <div class="habit-grid-2">
                                <div>
                                    <label class="form-label">Kapan?</label>
                                    <input type="text" name="surgery_date_text" class="form-control" placeholder="Contoh: tahun 2015 atau usia 25 tahun">
                                </div>
                                <div>
                                    <label class="form-label">Keterangan Operasi</label>
                                    <input type="text" name="surgery_detail" class="form-control" placeholder="Contoh: Cantengan, Usus buntu, dll">
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    {{-- LINGKUNGAN KERJA -> JSON work_environment --}}
                    <h6 class="mt-4 fw-bold text-primary">🏭 Kondisi & Lingkungan Kerja</h6>
                    <hr class="mt-1 mb-3">
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="toggleWorkEnv">
                        <label for="toggleWorkEnv" class="form-check-label">K3 (Centang jika Standar K3)</label>
                    </div>

                    <div id="workEnvFields" class="fx-grid-2" style="display:none;">
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">🔆</span> Fisika</label>
                        <select name="work_environment[physics]" class="form-select">
                          <option value="">- Pilih -</option>
                          <option value="no">Tidak</option>
                          <option value="yes">Ya</option>
                        </select>
                      </div>
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">⚗️</span> Kimia</label>
                        <select name="work_environment[chemistry]" class="form-select">
                          <option value="">- Pilih -</option>
                          <option value="no">Tidak</option>
                          <option value="yes">Ya</option>
                        </select>
                      </div>
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">🦟</span> Biologi</label>
                        <select name="work_environment[biology]" class="form-select">
                          <option value="">- Pilih -</option>
                          <option value="no">Tidak</option>
                          <option value="yes">Ya</option>
                        </select>
                      </div>
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">🪑</span> Ergonomi</label>
                        <select name="work_environment[ergonomic]" class="form-select">
                          <option value="">- Pilih -</option>
                          <option value="no">Tidak</option>
                          <option value="yes">Ya</option>
                        </select>
                      </div>
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">🧠</span> Psikososial</label>
                        <select name="work_environment[psychosocial]" class="form-select">
                          <option value="">- Pilih -</option>
                          <option value="no">Tidak</option>
                          <option value="yes">Ya</option>
                        </select>
                      </div>
                      <div class="fx-item">
                        <label class="form-label"><span class="fx-ico">📝</span> Catatan Tambahan</label>
                        <input type="text" name="work_environment[notes]" class="form-control" placeholder="Opsional">
                      </div>
                    </div>

                    {{-- RIWAYAT PENYAKIT KELUARGA --}}
                    <h6 class="mt-4 fw-bold text-primary">👨‍👩‍👧‍👦 Riwayat Penyakit Keluarga (Genetik)</h6>
                    <hr class="mt-1 mb-3">
                    <div class="mb-3">
                      <textarea name="family_disease_history" class="form-control" rows="2" placeholder="Contoh: Ayah: stroke/HT; Abang: DM"></textarea>
                    </div>

                    {{-- PEMERIKSAAN FISIK RINGKAS --}}
                    <h6 class="mt-4 fw-bold text-primary">🩺 Pemeriksaan Fisik (Ringkas)</h6>
                    <hr class="mt-1 mb-3">
                    @php
                        $fisik = [
                            'head'=>'Kepala',
                            'eyes'=>'Mata',
                            // 'eye_right'=>'Mata Kanan',
                            // 'eye_left'=>'Mata Kiri',
                            // 'color_blind'=>'Buta Warna',
                            // 'throat'=>'Tenggorokan',
                            'tht'=>'THT',
                            'teeth'=>'Gigi & Mulut',
                            'neck'=>'Leher',
                            'chest'=>'Dada',
                            'heart'=>'Jantung',
                            'lungs'=>'Paru',
                            'abdomen'=>'Abdomen',
                            'genital'=>'Genital',
                            'extremities'=>'Anggota Gerak',
                            'others'=>'Lain-lain'
                        ];
                    @endphp
                    @foreach($fisik as $name => $label)
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="text" name="{{ $name }}" class="form-control">
                        </div>
                    @endforeach
                </div>

                <input type="hidden" name="family_history_father" class="family_history_father">
                <input type="hidden" name="father_disease" class="father_disease">

                <input type="hidden" name="family_history_mother" class="family_history_mother">
                <input type="hidden" name="mother_disease" class="mother_disease">

                <input type="hidden" name="has_allergy" class="has_allergy">
                <input type="hidden" name="allergy_detail" class="allergy_detail">

                <input type="hidden" name="was_hospitalized" class="was_hospitalized">
                <input type="hidden" name="hospitalization_reason" class="hospitalization_reason">

                <input type="hidden" name="immunization_history" class="immunization_history">

                <input type="hidden" name="currently_sick" class="currently_sick">

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan Step 1</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal STEP 2: Ringkasan Dokter --}}
<div class="modal fade" id="modalStep2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formStep2">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Step 2 : Pemeriksaan Dokter</h5>
                    {{-- BS4 close button --}}
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                      <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="mcu_patient_id" id="step2_mcu_patient_id">

                    {{-- Preview ringkas dari Step 1 --}}
                    <div class="mb-3 p-3 border rounded nurse-preview-card">
                        <div class="d-flex justify-content-between align-items-center nurse-preview-header">
                            <strong>Ringkasan Pemeriksaan Awal</strong>
                            <a id="toggleNursePreview"
                               class="text-decoration-underline small"
                               href="#collapseNursePreview"
                               role="button"
                               aria-expanded="true"
                               aria-controls="collapseNursePreview">
                               Sembunyikan
                            </a>
                        </div>
                        <div class="collapse show mt-2" id="collapseNursePreview">
                            <div id="nursePreview">
                                <div class="text-muted small">Memuat data...</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-8">
                            <label class="form-label">Dokter</label>
                            <select name="doctor_id" id="doctor_id" class="form-select" required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach(\App\Models\Doctor::orderBy('full_name')->get() as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                           <div class="col-12 mt-2">
                            <label class="form-label">Kesimpulan</label>
                            <textarea name="diagnoses" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="col-12 mt-2">
                        <label class="form-label">Suggestion</label>
                        <select name="mcu_suggestion_template_id" id="template_suggestion_id" class="form-select"></select>
                    </div>

                    <div class="col-12 mt-2">
                        <label class="form-label">Saran</label>
                        <textarea name="suggestions" id="suggestions_textarea" class="form-control" rows="3" placeholder="Saran akan muncul di sini..."></textarea>
                    </div>
                    <div class="col-12 mt-2 d-none" id="other_suggestion_wrap">
                    <label class="form-label">Saran Lainnya</label>
                    <textarea name="other_suggestion"
                            id="other_suggestion"
                            class="form-control"
                            style="min-height: 120px; padding: 12px;"
                            placeholder="Masukkan saran lainnya..."></textarea>
                </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">Batal</button>
                    <button class="btn btn-success" type="submit">Simpan Step 2</button>
                </div>

                <input type="hidden" name="final_template_id" id="final_template_id">
            </form>
        </div>
    </div>
</div>

{{-- Modal Riwayat Pemeriksaan --}}
<div class="modal fade" id="modalHistory" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Riwayat Pemeriksaan & Ringkasan Dokter</h5>
        {{-- BS4 close button --}}
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="historyWrap"><div class="text-muted">Memuat...</div></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal" type="button">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script-js')
<script src="{{ asset('assets/adminpage/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/adminpage/js/axios.min.js') }}"></script>
<script src="{{ asset('assets/adminpage/js/sweetalert2@11.js') }}"></script>
<script>
$(function () {
    /* ================================================
    FIX PRODUCTION NORMALIZER START >>>
   ================================================= */
    function normalizeAll(h){
        const out = {};
        for (const k in h){
            const v = h[k];

            if (v === null || v === undefined || v === "null" || v === "") {
                out[k] = null;
                continue;
            }
            if (v === "1" || v === 1 || v === true) {
                out[k] = 1;
                continue;
            }
            if (v === "0" || v === 0 || v === false) {
                out[k] = 0;
                continue;
            }
            out[k] = v;
        }
        return out;
    }
    /* FIX PRODUCTION NORMALIZER END <<< */

     function normalizeTemplateText(str) {
        if (!str) return '';
        return String(str)
            .replace(/<br\s*\/?>/gi, "\n")
            .replace(/&nbsp;/gi, " ")
            .split("\n")
            .map(line => line.replace(/\s+/g, " ").trim())
            .filter(line => line.length > 0)
            .join("\n");
    }

    const table = $('#mcuPatientTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('mcu-records.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'full_name',   name: 'full_name' },
            { data: 'phone',       name: 'phone' },
            { data: 'birth_date',  name: 'birth_date' },
            { data: 'package_name',name: 'package_name' },
            { data: 'company_name',name: 'company_name' },
            { data: 'created_at',  name: 'created_at' },
            { data: 'action',      name: 'action', orderable:false, searchable:false }
        ]
    });

    // setelah draw: buang "Selesai", tambah tombol Riwayat jika belum ada
    $('#mcuPatientTable').on('draw.dt', function(){
        $('#mcuPatientTable button.btn.btn-sm.btn-secondary:contains("Selesai")').remove();

        $('#mcuPatientTable tbody tr').each(function(){
            const $row  = $(this);
            const $act  = $row.find('td').last();
            const id    = $act.find('.btn-step1').data('id') || $act.find('.btn-step2').data('id');
            if (!id) return;

            if ($act.find('.btn-step2').length === 0){
              $act.append(' <button class="btn btn-sm btn-success btn-step2" data-id="'+id+'">Step 2 : Pemeriksaan Dokter</button>');
            }
            if ($act.find('.btn-history').length === 0){
              $act.append(' <button class="btn btn-sm btn-primary btn-history mt-1" data-id="'+id+'">Riwayat</button>');
            }
            if ($act.find('.btn-export-pdf').length === 0){
                const urlLatest = "{{ route('mcu-records.patient.latest', ':id') }}".replace(':id', id);
                axios.get(urlLatest).then(r => {
                const recId = r?.data?.record?.id;
                if (!recId) return;
                //const urlPdf = "{{ route('mcu-records.export.pdf', ':rid') }}".replace(':rid', recId);
                let urlPdf = "{{ route('mcu-records.export.pdf', ':rid') }}".replace(':rid', recId);
                urlPdf += "?refresh=1";
                $act.append(' <a class="btn btn-sm btn-danger btn-export-pdf mt-1 text-white" href="'+urlPdf+'" target="_blank" rel="noopener" title="Export PDF">📄 PDF</a>');
                }).catch(()=>{});
            }
        });
    });

    // Init Select2 & Datepicker (modal-safe)
    function initModalPlugins(scope) {
        $(scope).find('#step1_exam_date, #summary_date').datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: true,
            yearRange: "1900:2099",
        });

        const $doc = $(scope).find('#doctor_id');
        if ($doc.length){
            if ($doc.hasClass('select2-hidden-accessible')) $doc.select2('destroy');
            $doc.select2({
                dropdownParent: $('#modalStep2 .modal-body'),
                width: '100%'
            });
        }
    }

    // === BMI helpers ===
    function getBMIStatus(bmi) {
        if (bmi < 18.5) return 'Kurus';
        if (bmi < 25)   return 'Normal';
        if (bmi < 30)   return 'Overweight';
        return 'Obesitas';
    }

    function autoCalcBMI() {
        const w = parseFloat($('#step1_weight').val()) || 0;
        const hcm = parseFloat($('#step1_height').val()) || 0;
        if (w > 0 && hcm > 0) {
            const hm = hcm / 100, bmi = w / (hm * hm);
            $('#step1_bmi').val(bmi.toFixed(1));
            $('#step1_bmi_status').val(getBMIStatus(bmi));
        }
    }

    $('#step1_bmi').on('input', function(){
        const v = parseFloat($(this).val());
        if (!isNaN(v)) $('#step1_bmi_status').val(getBMIStatus(v));
    });

    $(document).on('input', '.bmi-src', autoCalcBMI);

    $(document).on("change", '[name="exercises"]', function() {
        const val = $(this).val();
        if (val == "1") {
            $("#exercise_frequency_wrap").removeClass("d-none");
        } else {
            $("#exercise_frequency_wrap").addClass("d-none");
            $('[name="exercise_frequency"]').val('');
        }
    })

    // ==== RENDER VITAL COMPACT + ICON (untuk preview nurse) ====
    function renderVitalCompact(d){
        const safe = v => (v===null||v===undefined||v==='')?'-':String(v);
        const items = [
          {lbl:'Tanggal', ico:'📅', val: safe(d.examination_date)},
          {lbl:'TD (mmHg)',      ico:'🩺', val: safe(d.blood_pressure)},
          {lbl:'BB (kg)',      ico:'⚖️', val: (d.weight!=null?d.weight+' kg':'-')},
          {lbl:'TB (cm)',      ico:'📏', val: (d.height!=null?d.height+' cm':'-')},
          {lbl:'Nadi (Kali Per Menit)',    ico:'❤️', val: (d.pulse!=null?d.pulse+' Kali Per Menit':'-')},
          {lbl:'RR (Kali Per Menit)',      ico:'🌬️', val: (d.respiration_rate!=null?d.respiration_rate+' Kali Per Menit':'-')},
        ].map(it=>`
          <div class="np-vital-item">
            <span class="np-vital-icon" aria-hidden="true">${it.ico}</span>
            <div class="np-vital-text">
              <span class="np-vital-label">${it.lbl}</span>
              <span class="np-vital-value">${it.val}</span>
            </div>
          </div>`).join('');

        const bmiValue = safe(d.bmi), bmiStatus = safe(d.bmi_status);
        return `
          <div class="np-vital">
            <div class="np-vital-title">Tanda Vital</div>
            <div class="np-vital-grid">${items}
              <div class="np-vital-item">
                <span class="np-vital-icon" aria-hidden="true">📊</span>
                <div class="np-vital-text">
                  <span class="np-vital-label">BMI (kg/m²)</span>
                  <span class="np-vital-value np-bmi-chip">
                    <span class="np-bmi-badge">${bmiValue}</span>
                    <span class="np-bmi-badge">${bmiStatus}</span>
                  </span>
                </div>
              </div>
            </div>
          </div>`;
    }

    // ==== RENDER PHYSICAL (COMPACT preview) ====
    function renderPhysicalExamGrid(exam){
        const safe = v => (v===null||v===undefined||v==='')?'-':String(v);
        const rows = [
          {key:'head',         label:'Kepala',       ico:'🧠'},
          {key:'eyes',         label:'Mata',         ico:'👀'},
          {key:'tht',         label:'THT',          ico:'🗣️'},
        //   {key:'eye_right',    label:'Mata Kanan',   ico:'👁️'},
        //   {key:'eye_left',     label:'Mata Kiri',    ico:'👁️'},
        //   {key:'color_blind',  label:'Buta Warna',   ico:'🎨'},
        //   {key:'throat',       label:'Tenggorokan',  ico:'🗣️'},
          {key:'teeth',        label:'Gigi & Mulut',         ico:'😁'},
          {key:'neck',         label:'Leher',        ico:'🧍'},
          {key:'chest',        label:'Dada',         ico:'💪'},
          {key:'heart',        label:'Jantung',      ico:'❤️'},
          {key:'lungs',        label:'Paru',         ico:'🫁'},
          {key:'abdomen',      label:'Abdomen',      ico:'🩺'},
          {key:'genital',      label:'Genital',      ico:'⚕️'},
          {key:'extremities',  label:'Ekstremitas',  ico:'🦵'},
          {key:'others',       label:'Lain-lain',    ico:'📝'},
        ];
        const items = rows.map(r=>`
          <div class="np-phys-item">
            <span class="np-phys-icon" aria-hidden="true">${r.ico}</span>
            <div class="np-phys-text">
              <span class="np-phys-label">${r.label}</span>
              <span class="np-phys-value">${safe(exam?.[r.key])}</span>
            </div>
          </div>`).join('');
        return `<div class="np-phys">
          <div class="np-phys-title">Pemeriksaan Fisik</div>
          <div class="np-phys-grid">${items}</div>
        </div>`;
    }

    // ====== BUANG RINGKASAN SEDERHANA (bukan UI ikon/grid) ======
    function stripBasicSummary(){
        const $wrap = $('#nursePreview');

        // Hapus paragraf/list dengan pola "Tanggal/BB/Nadi/BMI/TD/TB/RR"
        $wrap.find('p, li').filter(function(){
            const t = $(this).text().trim().toLowerCase();
            return /(tanggal:|bb:|nadi:|bmi:|td:|tb:|rr:)/.test(t);
        }).each(function(){
            // kalau <li>, coba hapus list container kosongnya juga
            const $li = $(this);
            const $parent = $li.parent();
            $li.remove();
            if ($parent.is('ul,ol') && !$parent.text().trim()) $parent.remove();
        });

        // Hapus <details> yang judulnya "Pemeriksaan Fisik" (versi basic)
        $wrap.find('details').filter(function(){
            const s = $(this).find('> summary').first().text().trim().toLowerCase();
            return s === 'pemeriksaan fisik';
        }).remove();

        // Jaga-jaga: kalau ada block kecil bawaan (sering pakai .row.g-2.small)
        $wrap.find('.row.g-2.small').remove();
    }

    // ================== OPEN MODAL STEP 1 ==================
    $(document).on('click', '.btn-step1', function(){
        const id = $(this).data('id');
        // console.log("✅ STEP 1 CLICKED | patient_id =", id);

        $('#step1_mcu_patient_id').val(id);
        $('#formStep1')[0].reset();
        $('#modalStep1').modal('show');

        $('#modalStep1').on('shown.bs.modal', function(){
            initModalPlugins(this);

            // default date now
            const $date = $('#step1_exam_date');
            if(!$date.val()){
                const today = new Date();
                const y = today.getFullYear();
                const m = String(today.getMonth()+1).padStart(2,'0');
                const d = String(today.getDate()).padStart(2,'0');
                $date.val(`${y}-${m}-${d}`);
            }
        });

        // ==== load data lama Step1 + Step2 ====
        const urlLatest = "{{ route('mcu-records.patient.latest', ':id') }}".replace(':id', id);

        let latestRecord = null;

        axios.get(urlLatest)
            .then(res => {
                // console.log("✅ API /latest RESULT:", res.data);

                const rec = res.data?.record || {};
                latestRecord = rec;

                const ex  = res.data?.examination || {};
                const ph  = res.data?.history || {};

                // console.log("🟦 record:", rec);
                // console.log("🟩 examination:", ex);
                // console.log("🟨 patient_history:", ph);

                prefillStep1(rec, ex, ph);

                if(!rec.id && Object.keys(ph).length){
                    prefillStep1FromHistory(ph);
                }
            });

        const urlHealth = "{{ route('mcu-records.patient.health', ':id') }}".replace(':id', id);
        axios.get(urlHealth)
            .then(res => {
                // const h = res.data || {};
                const h = normalizeAll(res.data || {});
                $('#step2HealthPreview').html(renderStep2HealthPreview(h));

                // ✅ hanya pakai history kalau record bener-bener kosong
                if(!latestRecord?.id){
                    prefillStep1FromHistory(h);
                }
            });
    });

    function prefillStep1(rec, ex, patient_history = null){
        // console.log("✅ prefillStep1 CALLED");
        // console.log("🟦 rec:", rec);
        // console.log("🟩 ex:", ex);
        // console.log("🟨 patient_history:", patient_history);

        rec = rec || {};
        ex  = ex  || {};
        patient_history = patient_history || {};

        $('.family_history_father').val(
            rec.family_history_father ?? patient_history.family_history_father ?? ''
        );

        $('.father_disease').val(
            rec.father_disease ?? patient_history.father_disease ?? ''
        );

        $('.family_history_mother').val(
            rec.family_history_mother ?? patient_history.family_history_mother ?? ''
        );
        $('.mother_disease').val(
            rec.mother_disease ?? patient_history.mother_disease ?? ''
        );

        $('.has_allergy').val(
            rec.has_allergy ?? patient_history.has_allergy ?? ''
        );
        $('.allergy_detail').val(
            rec.allergy_detail ?? patient_history.allergy_detail ?? ''
        );

        $('.immunization_history').val(
            rec.immunization_history ?? patient_history.immunization_history ?? ''
        );

        $('.currently_sick').val(
            rec.currently_sick ?? patient_history.currently_sick ?? ''
        );

        $('.was_hospitalized').val(
            rec.was_hospitalized ?? patient_history.was_hospitalized ?? ''
        );

        $('.hospitalization_reason').val(
            rec.hospitalization_reason ?? patient_history.hospitalization_reason ?? ''
        );

        // ================== TANGGAL & TANDA VITAL ==================
        if(rec.examination_date) $('#step1_exam_date').val(rec.examination_date);
        if(ex.weight) $('#step1_weight').val(ex.weight);
        if(ex.height) $('#step1_height').val(ex.height);
        if(ex.pulse) $('[name="pulse"]').val(ex.pulse);
        if(ex.respiration_rate) $('[name="respiration_rate"]').val(ex.respiration_rate);
        if(ex.blood_pressure) $('[name="blood_pressure"]').val(ex.blood_pressure);
        if(ex.bmi) $('#step1_bmi').val(ex.bmi);
        if(ex.bmi_status) $('#step1_bmi_status').val(ex.bmi_status);

        if (ex.pulse_rhythm) {
            $('[name="pulse_rhythm"]').val(ex.pulse_rhythm);

            const labelMap = { regular: 'Teratur', irregular: 'Tidak Teratur' };
            const selectedVal = ex.pulse_rhythm;
            const label = labelMap[selectedVal] || selectedVal;
            $('[name="pulse_rhythm"] option:selected').text(label);
        }

        // ================== RIWAYAT DASAR (STRING BIASA) ==================
        if (!rec || Object.keys(rec).length === 0) {
            return;
        }

        // Keluhan: record > history
        if (rec.current_complaint !== null && rec.current_complaint !== undefined && rec.current_complaint !== '') {
            $('[name="current_complaint"]').val(rec.current_complaint);
        } else if (patient_history && patient_history.current_complaint) {
            $('[name="current_complaint"]').val(patient_history.current_complaint);
        }

        if(rec.medical_history !== null && rec.medical_history !== '') {
            $('[name="medical_history"]').val(rec.medical_history);
        } else if (patient_history?.hospitalization_reason) {
            $('[name="medical_history"]').val(patient_history.hospitalization_reason);
        }

        if(rec.immunization) $('[name="immunization"]').val(rec.immunization);
        if(rec.allergy) $('[name="allergy"]').val(rec.allergy);
        if(rec.family_disease_history) $('[name="family_disease_history"]').val(rec.family_disease_history);

        // ================== OBAT RUTIN ==================
        // Prioritas: record → history
        let takesMed = (rec.takes_medicine_regularly !== null && rec.takes_medicine_regularly !== undefined)
            ? rec.takes_medicine_regularly
            : patient_history.takes_medicine_regularly;

        if (takesMed !== null && takesMed !== undefined) {
            const val = String(takesMed);
            $('[name="takes_medicine_regularly"]').val(val).trigger('change');

            if (val === '1') {
                $('#medicine_wrap').removeClass('d-none');
                $('[name="medicine_name"]').val(rec.medicine_name || patient_history.medicine_name || '');
                $('[name="medicine_since"]').val(rec.medicine_since || patient_history.medicine_since || '');
            } else {
                $('#medicine_wrap').addClass('d-none');
                $('[name="medicine_name"]').val('');
                $('[name="medicine_since"]').val('');
            }
        }

        // ================== OLAHRAGA ==================
        if (rec.exercises !== null && rec.exercises !== undefined) {

            $('[name="exercises"]').val(String(rec.exercises)).trigger('change');

            if (rec.exercises == 1) {
                $('#exercise_frequency_wrap').removeClass('d-none');
                $('[name="exercise_frequency"]').val(rec.exercise_frequency || patient_history.exercise_frequency || '');
            } else {
                $('#exercise_frequency_wrap').addClass('d-none');
                $('[name="exercise_frequency"]').val('');
            }

        } else if (patient_history && patient_history.exercises != null) {

            $('[name="exercises"]').val(String(patient_history.exercises)).trigger('change');

            if (patient_history.exercises == 1) {
                $('#exercise_frequency_wrap').removeClass('d-none');
                $('[name="exercise_frequency"]').val(patient_history.exercise_frequency || '');
            } else {
                $('#exercise_frequency_wrap').addClass('d-none');
                $('[name="exercise_frequency"]').val('');
            }
        }

        // ================== ROKOK ==================
        let isSmoking = (rec.is_smoking !== null && rec.is_smoking !== undefined)
            ? rec.is_smoking
            : patient_history.is_smoking;

        if (isSmoking !== null && isSmoking !== undefined) {
            const val = String(isSmoking);
            $('[name="is_smoking"]').val(val).trigger('change');

            if (val === '1') {
                console.log('masuk ke merokok')
                $('#smoking_wrap').removeClass('d-none');
                // $('[name="smoking_per_day"]').val(rec.smoking_per_day || patient_history.smoking_per_day || '');
                // $('[name="smoking_level"]').val(rec.smoking_level || patient_history.smoking_level || '');
                // $('[name="smoking_type"]').val(rec.smoking_type || patient_history.smoking_type || '');
                // $('[name="smoking_since"]').val(rec.smoking_since || patient_history.smoking_since || '');

                $('[name="smoking_per_day"]').val(patient_history.smoking_per_day || '');
                $('[name="smoking_level"]').val(patient_history.smoking_level || '');
                $('[name="smoking_type"]').val(patient_history.smoking_type || '');
                $('[name="smoking_since"]').val(patient_history.smoking_since || '');
            } else {
                console.log('masuk ke gak merokok')
                $('#smoking_wrap').addClass('d-none');
                $('[name="smoking_per_day"]').val('');
                $('[name="smoking_level"]').val('');
                $('[name="smoking_type"]').val('');
                $('[name="smoking_since"]').val('');
            }
        }

        // ================== KOPI ==================
        // DB: rec.drinks_coffee (bool), coffee_per_day (string)
        let drinksCoffee = (rec.drinks_coffee !== null && rec.drinks_coffee !== undefined)
            ? rec.drinks_coffee
            : patient_history.drinks_coffee;

        if (drinksCoffee !== null && drinksCoffee !== undefined) {
            // const $sel = $('[name="habits[drinks_coffee]"]');
            const $sel = $('[name="drinks_coffee"]');
            if ($sel.length) {
                const valYN = drinksCoffee == 1 ? 'yes' : 'no';
                $sel.val(valYN).trigger('change');

                if (drinksCoffee == 1) {
                    $('#coffee_wrap').removeClass('d-none');
                    $('[name="coffee_per_day"]').val(rec.coffee_per_day || patient_history.coffee_per_day || '');
                } else {
                    $('#coffee_wrap').addClass('d-none');
                    $('[name="coffee_per_day"]').val('');
                }
            }
        }

    // ================== ALKOHOL (FIX FINAL) ==================
let drinksAlcohol =
    (rec.drinks_alcohol !== null && rec.drinks_alcohol !== undefined)
        ? rec.drinks_alcohol
        : patient_history.drinks_alcohol;

if (drinksAlcohol !== null && drinksAlcohol !== undefined) {
    const $sel = $('[name="drinks_alcohol"]');
    if ($sel.length) {

        // 🔥 WAJIB: pakai 1 / 0 (BUKAN yes / no)
        $sel.val(String(drinksAlcohol)).trigger('change');

        if (String(drinksAlcohol) === '1') {
            $('#alcohol_wrap').removeClass('d-none');

            // ✅ SATU-SATUNYA FIELD YANG DIPAKAI
            $('[name="alcohol_per_day"]').val(
                rec.alcohol_per_day || patient_history.alcohol_per_day || ''
            );
        } else {
            $('#alcohol_wrap').addClass('d-none');
            $('[name="alcohol_per_day"]').val('');
        }
    }
}

        // ================== KACAMATA ==================
        let wearsGlasses = (rec.wears_glasses !== null && rec.wears_glasses !== undefined)
            ? rec.wears_glasses
            : patient_history.wears_glasses;

        if (wearsGlasses !== null && wearsGlasses !== undefined) {
            const $sel = $('[name="wears_glasses"]');
            if ($sel.length) {
                const valYN = wearsGlasses == 1 ? 'yes' : 'no';
                $sel.val(valYN).trigger('change');
            }
        }

        // ================== TIDUR & OPERASI ==================
        // Sleep hours – hanya dari history (kalau suatu saat ditambah ke record, otomatis kebaca di sini dulu)
        if (rec.sleep_hours) {
            $('[name="sleep_hours"]').val(rec.sleep_hours);
        } else if (patient_history.sleep_hours) {
            $('[name="sleep_hours"]').val(patient_history.sleep_hours);
        }

        // Had surgery: record > history
        let hadSurgery = (rec.had_surgery !== null && rec.had_surgery !== undefined)
            ? rec.had_surgery
            : patient_history.had_surgery;

        if (hadSurgery !== null && hadSurgery !== undefined) {
            const $sel = $('[name="had_surgery"]');
            if ($sel.length) {
                const valYN = (hadSurgery == 1 || hadSurgery === 'yes') ? 'yes' : 'no';
                $sel.val(valYN).trigger('change');

                if (valYN === 'yes') {
                    $('#surgery_wrap').removeClass('d-none');

                    // surgery_date di record bisa string, di history bisa date/text
                    const surgDate = rec.surgery_date || rec.surgery_date_text || patient_history.surgery_date_text || patient_history.surgery_date || '';
                    const surgDetail = rec.surgery_detail || patient_history.surgery_detail || '';

                    $('[name="surgery_date_text"]').val(surgDate);
                    $('[name="surgery_detail"]').val(surgDetail);
                } else {
                    $('#surgery_wrap').addClass('d-none');
                    $('[name="surgery_date_text"]').val('');
                    $('[name="surgery_detail"]').val('');
                }
            }
        } else if (patient_history && (patient_history.had_surgery == 1 || patient_history.had_surgery === 'yes')) {
            // fallback kalau record kosong tapi history punya data operasi
            $('[name="had_surgery"]').val('yes').trigger('change');
            $('#surgery_wrap').removeClass('d-none');
            $('[name="surgery_date_text"]').val(patient_history.surgery_date_text || patient_history.surgery_date || '');
            $('[name="surgery_detail"]').val(patient_history.surgery_detail || '');
        }

        // ================== ALLERGY / IMMUNIZATION (history fallback) ==================
        if(!rec.allergy && (patient_history.allergy_detail || patient_history.has_allergy!=null)){
            const v = (patient_history.has_allergy==1
                ? (patient_history.allergy_detail || 'Ada alergi')
                : (patient_history.has_allergy == 0 ? 'Tidak' : '')
            );
            if (v) $('[name="allergy"]').val(v);
        }

        if(!rec.immunization && patient_history.immunization_history){
            $('[name="immunization"]').val(patient_history.immunization_history);
        }

        // ================== work_environment (MASIH JSON, GA DIUBAH) ==================
        let w = {};
        try {
            w = typeof rec.work_environment === 'string'
                ? JSON.parse(rec.work_environment || '{}')
                : (rec.work_environment || {});
        } catch(e){
            console.warn("parse work_environment failed", e);
            w = {};
        }

        setTimeout(() => {
            Object.keys(w).forEach(k => {
                const $el = $(`[name="work_environment[${k}]"]`);
                if ($el.length){
                    if ($el.is('select')) {
                        $el.val(w[k]).trigger('change');
                    } else {
                        $el.val(w[k]);
                    }
                }
            });

            if(Object.values(w).some(v => v !== null && v !== '' && v !== 'no')){
                $('#toggleWorkEnv').prop('checked', true);
                $('#workEnvFields').show();
            } else {
                $('#toggleWorkEnv').prop('checked', false);
                $('#workEnvFields').hide();
            }
        }, 200);

        // ================== PEMERIKSAAN FISIK ==================
        const fisik = [
            'head','eyes','eye_right','eye_left','color_blind','throat',
            'teeth','tht','neck','chest','heart','lungs','abdomen',
            'genital','extremities','others'
        ];
        fisik.forEach(k=>{
            if(ex[k]) $(`[name="${k}"]`).val(ex[k]);
        });
    }

    // ================== SUBMIT STEP 1 ==================
    $('#formStep1').on('submit', function(e){
        e.preventDefault();
        const fd = new FormData(this);
        // console.log("FORM DATA:", Object.fromEntries(fd.entries()));

        fd.set('complaint', $('[name="current_complaint"]').val() || '');

        // 🔧 FIX KONVERSI YA/TIDAK KE BOOLEAN 1/0 sebelum submit
        const boolFieldsYesNo = [
            'drinks_coffee',
            'drinks_alcohol',
            'wears_glasses',
            'had_surgery'
        ];

        boolFieldsYesNo.forEach(f => {
            if (fd.has(f)) {
                const v = fd.get(f);
                if (v === 'yes')  fd.set(f, 1);
                else if (v === 'no') fd.set(f, 0);
            }
        });

        // Untuk fields lain yang formatnya pure 0/1 tetap aman
        axios.post("{{ route('mcu-records.step-one.store') }}", fd)
            .then(res => {
                $('#modalStep1').modal('hide');
                table.ajax.reload(null,false);
                Swal.fire({
                    icon:'success',
                    title:'Pemeriksaan awal tersimpan',
                    toast:true,
                    position:'top-end',
                    showConfirmButton:false,
                    timer:1800
                });
            })
            .catch(err => {
                Swal.fire({
                    icon:'error',
                    title:'Gagal menyimpan Step 1',
                    text:(err.response?.data?.message || 'Terjadi kesalahan.')
                });
            });
    });

    // ==== RENDER PREVIEW STEP 2 (untuk Step 1) ====
    function safe(v){ return (v===null||v===undefined||v==='') ? '-' : String(v); }
    function yesNo(b){ return b==1 ? 'Ya' : (b==0 ? 'Tidak' : '-'); }
    function renderStep2HealthPreview(h) {
        const rows = [
        {ico:'👩', lbl:'Haid',            val: yesNo(h.is_menstruating)},
        {ico:'🤰', lbl:'Hamil',           val: yesNo(h.is_pregnant) + (h.pregnancy_age?` (${h.pregnancy_age})`: '')},
        {ico:'👓', lbl:'Kacamata',        val: yesNo(h.wears_glasses)},
        {ico:'💊', lbl:'Narkoba',         val: yesNo(h.used_drugs)},

        {ico:'🏃', lbl:'Olahraga',        val: (h.exercises? 'Ya' : (h.exercises===0?'Tidak':'-')) + (h.exercise_frequency?` — ${h.exercise_frequency}x/minggu`:'')},
        {ico:'🚬', lbl:'Merokok',         val: (h.is_smoking? 'Ya' : (h.is_smoking===0?'Tidak':'-')) + (h.smoking_per_day?` — ${h.smoking_per_day} batang/hari`:'')},
        {ico:'☕', lbl:'Kopi',             val: (h.drinks_coffee? 'Ya' : (h.drinks_coffee===0?'Tidak':'-')) + (h.coffee_per_day?` — ${h.coffee_per_day} gelas/hari`:'')},
        {ico:'🍺', lbl:'Alkohol',         val: (h.drinks_alcohol? 'Ya' : (h.drinks_alcohol===0?'Tidak':'-')) + (h.alcohol_per_day?` — ${h.alcohol_per_day} gelas/hari`:'')},

        {ico:'🏥', lbl:'Pernah Dirawat',  val: yesNo(h.was_hospitalized) + (h.hospitalization_reason?` — ${h.hospitalization_reason}`:'')},
        {ico:'💊', lbl:'Obat Rutin',      val: yesNo(h.takes_medicine_regularly) + (h.medicine_name?` — ${h.medicine_name}`:'')},

        {ico:'🩺', lbl:'Pernah Operasi',  val: yesNo(h.had_surgery) + (h.surgery_date?` — ${h.surgery_date}`:'') + (h.surgery_detail?` — ${h.surgery_detail}`:'')},

        {ico:'👩‍👦', lbl:'Riwayat Ibu',  val: (h.family_history_mother? 'Ya' : (h.family_history_mother===0?'Tidak':'-')) + (h.mother_disease?` — ${h.mother_disease}`:'')},
        {ico:'👨‍👦', lbl:'Riwayat Ayah',  val: (h.family_history_father? 'Ya' : (h.family_history_father===0?'Tidak':'-')) + (h.father_disease?` — ${h.father_disease}`:'')},

        {ico:'🤒', lbl:'Sedang Sakit',    val: yesNo(h.currently_sick) + (h.current_complaint?` — ${h.current_complaint}`:'')},
        {ico:'🌿', lbl:'Alergi',          val: yesNo(h.has_allergy) + (h.allergy_detail?` — ${h.allergy_detail}`:'')},
        {ico:'💉', lbl:'Imunisasi',       val: safe(h.immunization_history)},
        ];

        const trs = rows.map(r => `
        <tr>
            <td style="width:38px">${r.ico}</td>
            <td style="width:200px"><strong>${r.lbl}</strong></td>
            <td>${safe(r.val)}</td>
        </tr>`).join('');

        return `
        <table class="table table-sm table-bordered mb-0">
            <tbody>${trs}</tbody>
        </table>`;
    }

    // ================== PREFILL STEP 1 DARI HISTORY (fallback kalau record kosong) ==================
    function prefillStep1FromHistory(h){
        // console.log("✅ prefillStep1FromHistory CALLED");
        // console.log("🟨 history DATA:", h);

        h = h || {};

        // Set hidden input
         $('.family_history_father').val(h.family_history_father ?? '');
         $('.father_disease').val(h.father_disease ?? '');

         $('.family_history_mother').val(h.family_history_mother ?? '');
         $('.mother_disease').val(h.mother_disease ?? '');

         $('.has_allergy').val(h.has_allergy ?? '');
         $('.allergy_detail').val(h.allergy_detail ?? '');

         $('.immunization_history').val(h.immunization_history ?? '');

         $('.currently_sick').val(h.currently_sick ?? '');

         $('.complaint').val(
            h.current_complaint ?? h.current_complaint ?? ''
        );

        if ($('[name="medical_history"]').val()?.trim() !== '') return;

        if (h.current_complaint) $('[name="current_complaint"]').val(h.current_complaint);

        if (h.allergy_detail || h.has_allergy!=null){
            const v = (h.has_allergy==1 ? (h.allergy_detail || 'Ada alergi') : (h.has_allergy==0 ? 'Tidak' : ''));
            $('[name="allergy"]').val(v);
            $('.has_allergy').val(h.has_allergy);
            $('.allergy_detail').val(h.allergy_detail);
        }

        if (h.immunization_history) $('[name="immunization"]').val(h.immunization_history);
        if (h.immunization_history) $('[name="immunization_history"]').val(h.immunization_history);

        const medParts = [];

        // ✅ Pernah dirawat
        if (h.was_hospitalized == 1) {
            const reason = (h.hospitalization_reason || '').trim();
            const line = reason ? `Pernah dirawat: ${reason}` : `Pernah dirawat`;
            medParts.push(line);

            $('.was_hopitalized').val(h.was_hospitalized);
            $('.hospitalization_reason').val(h.hospitalization_reason);
        }

        // ✅ Obat rutin
        if (h.takes_medicine_regularly == 1) {
            const medName  = (h.medicine_name || '').trim();
            const medSince = (h.medicine_since || h.medicine_since_text || '').trim();

            let line = 'Obat rutin';
            if (medName) {
                line += `: ${medName}`;
            }
            if (medSince) {
                line += ` (${medSince})`;
            }
            medParts.push(line);
        }

        // ✅ Operasi
        if (h.had_surgery == 1) {
            const surgDetail = (h.surgery_detail || '').trim();
            const surgDate   = (h.surgery_date_text || h.surgery_date || '').trim();

            let line = 'Operasi';
            if (surgDetail) {
                line += `: ${surgDetail}`;
            }
            if (surgDate) {
                line += ` (${surgDate})`;
            }
            medParts.push(line);
        }

        // ✅ Riwayat narkoba
        if (h.used_drugs == 1) {
            medParts.push('Riwayat penggunaan narkoba: Ya');
        }

        if (medParts.length) {
            $('[name="medical_history"]').val(medParts.join('\n'));
        }

        // === OBAT ===
        if (h.takes_medicine_regularly!=null) {
            $('[name="takes_medicine_regularly"]').val(String(h.takes_medicine_regularly)).trigger('change');
            if (h.takes_medicine_regularly==1) {
                $('#medicine_wrap').removeClass('d-none');
                $('[name="medicine_name"]').val(h.medicine_name||'');
                $('[name="medicine_since"]').val(h.medicine_since||'');
            } else {
                $('#medicine_wrap').addClass('d-none');
                $('[name="medicine_name"]').val('');
                $('[name="medicine_since"]').val('');
            }
        }

        // === OLAHRAGA ===
        if (h.exercises != null) {

            $('[name="exercises"]').val(String(h.exercises)).trigger('change');

            if (h.exercises == 1) {
                $('#exercise_frequency_wrap').removeClass('d-none');
                $('[name="exercise_frequency"]').val(h.exercise_frequency || '');
            } else {
                $('#exercise_frequency_wrap').addClass('d-none');
                $('[name="exercise_frequency"]').val('');
            }
        }


        // === ROKOK ===
        if (h.is_smoking!=null) {
            $('[name="is_smoking"]').val(String(h.is_smoking)).trigger('change');
            if (h.is_smoking==1) {
                $('#smoking_wrap').removeClass('d-none');
                $('[name="smoking_per_day"]').val(h.smoking_per_day||'');
                $('[name="smoking_level"]').val(h.smoking_level||'');
                $('[name="smoking_type"]').val(h.smoking_type||'');
                $('[name="smoking_since"]').val(h.smoking_since||'');
            } else {
                $('#smoking_wrap').addClass('d-none');
                $('[name="smoking_per_day"]').val('');
                $('[name="smoking_level"]').val('');
                $('[name="smoking_type"]').val('');
                $('[name="smoking_since"]').val('');
            }
        }

        // === ☕ KOPI ===
        if (h.drinks_coffee != null) {
            const $sel = $('[name="drinks_coffee"]');
            if ($sel.length) {
                const val = h.drinks_coffee == 1 ? 'yes' : 'no';
                $sel.val(val).trigger('change');
                if (h.drinks_coffee == 1) {
                    $('#coffee_wrap').removeClass('d-none');
                    $('[name="coffee_per_day"]').val(h.coffee_per_day || '');
                } else {
                    $('#coffee_wrap').addClass('d-none');
                    $('[name="coffee_per_day"]').val('');
                }
            }
        }

        // === ALKOHOL ===
        if (h.drinks_alcohol!=null) {
            $('[name="drinks_alcohol"]').val(h.drinks_alcohol==1 ? 'yes' : 'no').trigger('change');
            if (h.drinks_alcohol==1) {
                $('#alcohol_wrap').removeClass('d-none');
                $('[name="alcohol_per_day"]').val(h.alcohol_per_day||'');

            } else {
                $('#alcohol_wrap').addClass('d-none');
                $('[name="alcohol_per_day"]').val('');

            }
        }

        // === KACAMATA ===
        if (h.wears_glasses!=null) {
            $('[name="wears_glasses"]').val(h.wears_glasses==1 ? 'yes' : 'no').trigger('change');
        }

        // === RIWAYAT KELUARGA ===
        const $famField = $('[name="family_disease_history"]');
        const currentFamVal = ($famField.val() || '').trim();

        if (currentFamVal === '') {
            const fam = [];
            if (h.family_history_mother==1) {
                fam.push(`Ibu: ${h.mother_disease || '-'}`);
                $('.family_history_mother').val(h.family_history_mother);
                $('.mother_disease').val(h.mother_disease);
            }
            if (h.family_history_father==1) {
                fam.push(`Ayah: ${h.father_disease || '-'}`);
                $('.family_history_father').val(h.family_history_father);
                $('.father_disease').val(h.father_disease);
            }
            if (fam.length) {
                $famField.val(fam.join('; '));
            }
        }
    }

    // ================== GENERIC TOGGLE Ya/Tidak (data-target) ==================
    $(document).on('change', '.toggle-select', function(){
        const target = $(this).data('target');
        if (!target) return;

        const val = $(this).val();
        // support "1"/"0" dan "yes"/"no"
        if (val === '1' || val === 'yes') {
            $(target).removeClass('d-none');
        } else {
            $(target).addClass('d-none');
        }
    });

    // ================== OPEN MODAL STEP 2 ==================
    $('#modalStep2').on('shown.bs.modal', function(){
        initModalPlugins(this);
        setTimeout(()=>initModalPlugins(this), 0);

        initTemplateSuggestion(this);

        // === AUTO RESIZE TEXTAREA ===
        function autoResizeTextarea(el) {
            el.style.height = "auto";
            el.style.height = (el.scrollHeight) + "px";
        }

        // Resize semua textarea yang ada di modal saat dibuka
        $('#modalStep2 textarea').each(function() {
            autoResizeTextarea(this);
        });

        // Resize ketika user mengetik
        $('#modalStep2 textarea').on('input', function() {
            autoResizeTextarea(this);
        });

        // default date now
        const $date = $('#summary_date');
        if(!$date.val()){
            const today = new Date();
            const y = today.getFullYear();
            const m = String(today.getMonth()+1).padStart(2,'0');
            const d = String(today.getDate()).padStart(2,'0');
            $date.val(`${y}-${m}-${d}`);
        }
    });

    $(document).on('click', '.btn-step2', function(){
        if ($(this).prop('disabled')) return;
        const id = $(this).data('id');
        $('#step2_mcu_patient_id').val(id);
        $('#formStep2')[0].reset();
        $('#modalStep2').modal('show');

        const urlLatest = "{{ route('mcu-records.patient.latest', ':id') }}".replace(':id', id);
        axios.get(urlLatest)
            .then(res => {
                // console.log("latestByPatient result:", res.data);

                const sum = res.data?.summary;
                if (sum) {
                    prefillStep2(sum);
                }
            });

        axios.get("{{ route('mcu-records.step-one.preview', ':id') }}".replace(':id', id))
            .then(res => {
                if (res.data?.html) {
                    $('#nursePreview').html(res.data.html);
                    stripBasicSummary();

                    const urlLatest2 = "{{ route('mcu-records.patient.latest', ':id') }}".replace(':id', id);
                    axios.get(urlLatest2).then(r2 => {
                        const rec = r2.data?.record || {};
                        const ex  = r2.data?.examination || {};
                        $('#nursePreview').prepend(`<div id="npVital">${renderVitalCompact({
                            examination_date: rec?.examination_date,
                            blood_pressure: ex?.blood_pressure,
                            weight: ex?.weight, height: ex?.height,
                            pulse: ex?.pulse, respiration_rate: ex?.respiration_rate,
                            bmi: ex?.bmi, bmi_status: ex?.bmi_status
                        })}</div>`);
                        $('#nursePreview').append(`<div id="npPhys">${renderPhysicalExamGrid(ex)}</div>`);
                    }).catch(()=>{});
                } else {
                    const d = res.data || {};
                    const vital = renderVitalCompact(d);
                    const phys  = renderPhysicalExamGrid(d);
                    $('#nursePreview').html(vital + phys);
                }
            })
            .catch(() => {
                $('#nursePreview').html('<div class="text-danger small">Gagal memuat ringkasan pemeriksaan awal.</div>');
            });
        });

        function prefillStep2(sum){
            // console.log("=== prefillStep2 CALLED ===", sum);

            if (sum.summary_date)
                $('#summary_date').val(sum.summary_date);

            // Dokter
            if (sum.doctor_id){
                const $doc = $('#doctor_id');
                $doc.append(new Option(sum.doctor_name || ('Dokter #' + sum.doctor_id), sum.doctor_id, true, true))
                    .trigger('change');
            }

            // Diagnosa
            if (sum.diagnoses)
                $('[name="diagnoses"]').val(sum.diagnoses);

                const $tpl        = $('#template_suggestion_id');
                const $taTpl      = $('#suggestions_textarea');
                const $wrapOther  = $('#other_suggestion_wrap');
                const $taOther    = $('#other_suggestion');

                // CASE 1 — OTHER (template_id = null)
                if (sum.mcu_suggestion_template_id === null){
                    // console.log("OTHER mode");

                    $tpl.val("OTHER").trigger('change');

                    setTimeout(() => {
                        $wrapOther.removeClass('d-none');
                        $taOther.val(sum.other_suggestion || '');
                    }, 80);

                    $taTpl.closest('.col-12').addClass('d-none');
                    $taTpl.val('');

                    return;
                }

                // ==========================
                // CASE 2 — TEMPLATE NORMAL
                // ==========================

                const templateName = sum.template_name || ("Template #" + sum.mcu_suggestion_template_id);

                const templateDesc = sum.template_description || '';

                const opt = new Option(
                    templateName,
                    sum.mcu_suggestion_template_id,
                    true,
                    true
                );

                $(opt).data('data', {
                    id: sum.mcu_suggestion_template_id,
                    text: templateName,
                    description: templateDesc
                });

                $tpl.append(opt).trigger('change');

                setTimeout(() => {
                    $wrapOther.addClass('d-none');
                    $taOther.val('');

                    $taTpl.closest('.col-12').removeClass('d-none');

                    // --- LOGIKA FALLBACK DATA LAMA ---
                    const savedSug   = (sum.suggestions || '').trim();
                    const nameLower  = (templateName || '').trim().toLowerCase();
                    const descText   = normalizeTemplateText(templateDesc || templateName);

                    let finalText;

                    if (!savedSug) {
                        // 1) Kalau memang kosong di DB → pakai description template
                        finalText = descText;
                    } else if (savedSug.toLowerCase() === nameLower && descText) {
                        // 2) Data lama rusak: suggestions = "Obesitas" / "Prediabetes - Diabetes"
                        //    → kita anggap itu cuma judul, ganti dengan description lengkap
                        finalText = descText;
                    } else {
                        // 3) Data normal (user mungkin sudah edit manual)
                        finalText = savedSug;
                    }

                    $taTpl.val(finalText);
                }, 80);
        }

    // Submit Step2
    $('#formStep2').on('submit', function(e){

        e.preventDefault();
        let tplVal = $('#template_suggestion_id').val();
        if(tplVal === "OTHER") {
            $('#final_template_id').val("");
            // console.log('non other')
        } else {
            $('#final_template_id').val(tplVal);
            // console.log('non other')
        }


        const fd = new FormData(this);
        const plain = {};
        fd.forEach((v,k)=>{ plain[k]=v; });

        // console.log("🔥 FORM DATA (Step2):", plain);
        axios.post("{{ route('mcu-records.step-two.store') }}", fd)
            .then(res => {
                $('#modalStep2').modal('hide');
                table.ajax.reload(null,false);
                Swal.fire({ icon:'success', title:'Pemeriksaan dokter tersimpan', toast:true, position:'top-end', showConfirmButton:false, timer:1800 });
            })
            .catch(err => {
                Swal.fire({ icon:'error', title:'Gagal menyimpan Step 2', text:(err.response?.data?.message || 'Terjadi kesalahan.') });
            });
    });

    // Toggle preview perawat
    $(document).on('click', '#toggleNursePreview', function(e){
        e.preventDefault();
        const $target = $('#collapseNursePreview');
        const willShow = !$target.hasClass('show');
        $target.toggleClass('show', willShow);
        $(this).attr('aria-expanded', willShow)
               .text(willShow ? 'Sembunyikan' : 'Lihat');
    });

    $(document).on('click', '#toggleStep2Preview', function(e){
        e.preventDefault();
        const $target = $('#collapseStep2Preview');
        const willShow = !$target.hasClass('show');
        $target.toggleClass('show', willShow);
        $(this)
            .attr('aria-expanded', willShow)
            .text(willShow ? 'Sembunyikan' : 'Lihat');
    });

    // tombol Riwayat
    $(document).on('click', '.btn-history', function(){
        const id = $(this).data('id');
        $('#modalHistory').modal('show');
        $('#historyWrap').html('<div class="text-muted">Memuat...</div>');

        axios.get("{{ route('mcu-records.patient.history', ':id') }}".replace(':id', id))
          .then(res => {
            const rows = Array.isArray(res.data) ? res.data : [];
            if (!rows.length){
              $('#historyWrap').html('<div class="text-muted">Belum ada riwayat.</div>');
              return;
            }

            const safe = v => (v===null||v===undefined||v==='')?'-':String(v);
            const fmtDate = (ymd) => {
              if(!ymd) return '-';
              const p = String(ymd).split('-');
              if (p.length === 3){
                const d = new Date(p[0], p[1]-1, p[2]);
                return d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' });
              }
              return ymd;
            };
            const parseMaybeJSON = (val) => {
              if (!val) return {};
              if (typeof val === 'object') return val;
              try { return JSON.parse(val); } catch { return {}; }
            };

            function renderTableRows(arr){
              return arr.map(r => `
                <tr>
                  <td style="width:38px">${r.ico || ''}</td>
                  <td style="width:200px"><strong>${r.lbl}</strong></td>
                  <td>${r.val}</td>
                </tr>
              `).join('');
            }

            function renderVital(d){
              const items = [
                {ico:'🩺', lbl:'Tekanan Darah (mmHg)', val: safe(d.blood_pressure)},
                {ico:'⚖️', lbl:'Berat Badan (kg)',   val: d.weight!=null?`${d.weight} kg`:'-'},
                {ico:'📏', lbl:'Tinggi Badan (cm)',  val: d.height!=null?`${d.height} cm`:'-'},
                {ico:'❤️', lbl:'Nadi (Kali Per Menit)',          val: d.pulse!=null?`${d.pulse} Kali Per Menit`:'-'},
                {ico:'🌬️', lbl:'RR (Kali Per Menit)',            val: d.respiration_rate!=null?`${d.respiration_rate} Kali Per Menit`:'-'},
                {ico:'📊', lbl:'BMI (kg/m²)',           val: d.bmi!=null?`${d.bmi} (${safe(d.bmi_status)})`:'-'},
              ];
              return `
                <h6 class="mb-2">🧾 Tanda Vital</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderRiwayatKesehatan(rec){
              const items = [
                {ico:'🤒', lbl:'Keluhan',            val: safe(rec.complaint).replace(/\n/g,'<br>')},
                {ico:'📚', lbl:'Riwayat Penyakit',   val: safe(rec.medical_history).replace(/\n/g,'<br>')},
                {ico:'💉', lbl:'Imunisasi / Vaksin', val: safe(rec.immunization).replace(/\n/g,'<br>')},
                {ico:'🌿', lbl:'Alergi',             val: safe(rec.allergy).replace(/\n/g,'<br>')},
              ];
              return `
                <h6 class="mb-2">🩹 Riwayat Kesehatan</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderHabits(habitsRaw){
              const h = parseMaybeJSON(habitsRaw);
              const items = [
                {ico:'💊', lbl:'Obat',        val: safe(h.medication)},
                {ico:'🏃', lbl:'Olahraga',    val: safe(h.exercise)},
                {ico:'🚬', lbl:'Rokok',       val: safe(h.smoking)},
                {ico:'☕', lbl:'Kopi',         val: safe(h.coffee)},
                {ico:'🍺', lbl:'Alkohol',     val: safe(h.alcohol)},
                {ico:'😴', lbl:'Lama Tidur',  val: safe(h.sleep_hours)},
                {ico:'👓', lbl:'Kacamata',    val: safe(h.glasses)},
              ];
              return `
                <h6 class="mb-2">🧠 Kebiasaan</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderWorkEnv(envRaw){
              const w = parseMaybeJSON(envRaw);
              const items = [
                {ico:'🔆', lbl:'Fisika',      val: safe(w.physics)},
                {ico:'⚗️', lbl:'Kimia',       val: safe(w.chemistry)},
                {ico:'🦟', lbl:'Biologi',     val: safe(w.biology)},
                {ico:'🪑', lbl:'Ergonomi',    val: safe(w.ergonomic)},
                {ico:'🧠', lbl:'Psikososial', val: safe(w.psychosocial)},
                {ico:'📝', lbl:'Catatan',     val: safe(w.notes)},
              ];
              return `
                <h6 class="mb-2">🏭 Keadaan Tempat Kerja</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderPhys(exam){
              const rows = [
                {ico:'🧠', lbl:'Kepala',       key:'head'},
                {ico:'👀', lbl:'Mata',         key:'eyes'},
                {ico:'👁️', lbl:'Mata Kanan',   key:'eye_right'},
                {ico:'👁️', lbl:'Mata Kiri',    key:'eye_left'},
                {ico:'🎨', lbl:'Buta Warna',   key:'color_blind'},
                {ico:'🗣️', lbl:'Tenggorokan',  key:'throat'},
                {ico:'😁', lbl:'Gigi & Mulut',         key:'teeth'},
                {ico:'🧍', lbl:'Leher',        key:'neck'},
                {ico:'💪', lbl:'Dada',         key:'chest'},
                {ico:'❤️', lbl:'Jantung',      key:'heart'},
                {ico:'🫁', lbl:'Paru',         key:'lungs'},
                {ico:'🩺', lbl:'Abdomen',      key:'abdomen'},
                {ico:'⚕️', lbl:'Genital',      key:'genital'},
                {ico:'🦵', lbl:'Ekstremitas',  key:'extremities'},
                {ico:'📝', lbl:'Lain-lain',    key:'others'},
              ];
              const items = rows.map(r => ({ ico:r.ico, lbl:r.lbl, val: safe((exam||{})[r.key]) }));
              return `
                <h6 class="mb-2">🧑‍⚕️ Pemeriksaan Fisik</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderSummary(sum){
              if (!sum){
                return `
                  <h6 class="mb-2">🩺 Ringkasan Dokter</h6>
                  <div class="text-muted mb-3">Belum ada ringkasan dokter.</div>`;
              }
              const diag = safe(sum.diagnoses).replace(/\n/g,'<br>');
              const sug  = safe(sum.suggestions).replace(/\n/g,'<br>');
              const tgl  = safe(sum.summary_date);
              const doc  = safe(sum.doctor_name || sum.doctor_full_name);
              const items = [
                {ico:'📅', lbl:'Tanggal',   val: tgl},
                {ico:'👨‍⚕️', lbl:'Dokter',  val: doc},
                {ico:'🧪', lbl:'Diagnosa',  val: diag},
                {ico:'💡', lbl:'Saran',     val: sug},
              ];
              return `
                <h6 class="mb-2">🩺 Ringkasan Dokter</h6>
                <table class="table table-sm table-bordered mb-3">
                  <tbody>
                    ${renderTableRows(items)}
                  </tbody>
                </table>`;
            }

            function renderDetail(entry){
              const rec = entry.record || entry;        // record Step 1
              const ex  = entry.examination || {};      // pemeriksaan/vital
              const sum = entry.summary || null;        // ringkasan dokter (opsional)

              return `
                <div class="p-2 border rounded mb-3">
                  ${renderVital(ex)}
                  ${renderRiwayatKesehatan(rec)}
                  ${renderHabits(rec.habits)}
                  ${renderWorkEnv(rec.work_environment)}
                  <h6 class="mb-2">👨‍👩‍👧‍👦 Riwayat Penyakit Keluarga</h6>
                  <table class="table table-sm table-bordered mb-3">
                    <tbody>
                      <tr>
                        <td style="width:38px">👪</td>
                        <td style="width:200px"><strong>Riwayat Keluarga</strong></td>
                        <td>${safe(rec.family_disease_history).replace(/\n/g,'<br>')}</td>
                      </tr>
                    </tbody>
                  </table>
                  ${renderPhys(ex)}
                  ${renderSummary(sum)}
                </div>`;
            }

            const groups = {};
            rows.forEach(r => {
              const key = r.examination_date || (r.record && r.record.examination_date) || '-';
              (groups[key] ||= []).push(r);
            });

            const sortedDates = Object.keys(groups).sort((a,b) => a.localeCompare(b));
            let html = '<div class="hist-acc">';
            sortedDates.forEach(dateKey => {
              const list = groups[dateKey];
              const firstWithSummary = list.find(x => x.summary && (x.summary.doctor_name || x.summary.doctor_full_name));
              const headerDoc = firstWithSummary
                ? (firstWithSummary.summary.doctor_name || firstWithSummary.summary.doctor_full_name)
                : '-';

              html += `
                <div class="hist-item" data-date="${dateKey}">
                  <div class="hist-head">
                    <div class="hist-title">${fmtDate(dateKey)}</div>
                    <div class="hist-meta">Dokter: <strong>${headerDoc}</strong></div>
                    <button type="button" class="btn btn-sm btn-outline-primary hist-toggle ms-auto">Lihat Detail</button>
                  </div>
                  <div class="hist-body">
                    ${list.map(renderDetail).join('')}
                  </div>
                </div>`;
            });
            html += '</div>';

            $('#historyWrap').html(html);
          })
          .catch(() => {
            $('#historyWrap').html('<div class="text-danger">Gagal memuat riwayat.</div>');
          });
    });

    $(document).on('click', '.hist-toggle', function(e){
      e.preventDefault();
      const $item = $(this).closest('.hist-item');
      const open = $item.hasClass('open');
      $item.toggleClass('open', !open);
      $(this).text(!open ? 'Sembunyikan' : 'Lihat Detail');
    });

    // Toggle K3 Checkbox
    $(document).on('change', '#toggleWorkEnv', function(){
        if($(this).is(':checked')){
            $('#workEnvFields').slideDown();
        } else {
            $('#workEnvFields').slideUp();
            // reset value kalau unchecked
            $('#workEnvFields').find('select, input').val('');
        }
    });

    // Generic toggle untuk select
    $(document).on('change', '.toggle-select', function(){
        const target = $(this).data('target');
        if(!target) return;
        if($(this).val() == "1" || $(this).val() == "yes"){
            $(target).removeClass('d-none');
        } else {
            $(target).addClass('d-none').find('input,select').val('');
        }
    });

    // === INIT TEMPLATE SUGGESTION (Select2 AJAX) ===
    function initTemplateSuggestion(scope){
        const $tpl = $(scope).find('#template_suggestion_id');

        if($tpl.length)
        {
            if ($tpl.hasClass('select2-hidden-accessible')) {
                $tpl.select2('destroy');
            }

            $tpl.select2({
                dropdownParent: $('#modalStep2 .modal-body'),
                width: '100%',
                ajax: {
                    url: "{{ route('mcu-suggestions.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: params => ({ q: params.term }),
                    processResults: data => {

                        // normalisasi array dari response
                        let list = [];
                        if (Array.isArray(data)) list = data;
                        else if (Array.isArray(data.data)) list = data.data;
                        else if (Array.isArray(data.results)) list = data.results;

                        // mapping template DB
                        let results = list.map(item => ({
                            id: item.id,
                            text: item.name,
                            description: item.description
                        }));

                        // tambahkan OTHER
                        results.push({
                            id: "OTHER",
                            text: "Other",
                            description: null
                        });

                        return { results };
                    }
                },
                // 🔥 Tambahkan mulai dari sini
                templateSelection: (data) => {
                    return data.text || data.id;
                },

                escapeMarkup: function (m) {
                    return m;
                },
                placeholder: '-- Pilih Template --'
            });

            // ===========================
            // CHANGE HANDLER LOGIC
            // ===========================
            $tpl.on('change', function(){

                const val = $(this).val();
                const selectedList = $tpl.select2('data');
                const selectedData = selectedList && selectedList[0] ? selectedList[0] : null;

                if (!selectedData) {
                    console.warn("selectedData EMPTY — SKIP");
                    return;
                }

                if(val === "OTHER"){
                    $('#suggestions_textarea').val('').closest('.col-12').addClass('d-none');
                    $('#other_suggestion_wrap').removeClass('d-none');
                    $('#other_suggestion').val('').focus();
                    return;
                }

                $('#suggestions_textarea').closest('.col-12').removeClass('d-none');
                $('#other_suggestion_wrap').addClass('d-none');
                $('#other_suggestion').val('');

                const desc = selectedData.description || selectedData.text || '';
                $('#suggestions_textarea').val(normalizeTemplateText(desc));
            });

        }
    }

    // PATCH DATE FILTER START (tambahan aman)
    const $from = $('#from_date');
    const $to   = $('#to_date');

    $("#from_date, #to_date").datepicker({
        dateFormat: "yy-mm-dd",
        changeMonth: true,
        changeYear: true,
        autoclose: true
    });

    function reloadDataTable(from, to) {
        const query = (from && to)
            ? "{{ route('mcu-records.data') }}?from_date=" + from + "&to_date=" + to
            : "{{ route('mcu-records.data') }}";
        $('#mcuPatientTable').DataTable().ajax.url(query).load();
    }

    $('#btnExportExcel').on('click', function (e) {
        e.preventDefault();
        const from = $from.val();
        const to = $to.val();
        const url = "{{ route('mcu-records.export.excel') }}?from_date=" + from + "&to_date=" + to;
        window.open(url, '_blank');
    });

    function fmt(d){
        const y = d.getFullYear();
        const m = String(d.getMonth()+1).padStart(2,'0');
        const day = String(d.getDate()).padStart(2,'0');
        return `${y}-${m}-${day}`;
    }

    $from.add($to).on('change', function () {
        const from = $from.val();
        const to = $to.val();
        if (from && to) {
            reloadDataTable(from, to);
        } else {
            reloadDataTable();
        }
    });
});
</script>
@endpush


