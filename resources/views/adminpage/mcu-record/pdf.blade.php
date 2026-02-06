 @php
    // =============================================================
    // Helper aman khusus view ini (hindari bentrok dgn helper lain)
    // =============================================================
    if (!function_exists('sp')) {
        function sp($v){
            return $v !== null && $v !== '' ? $v : '-';
        }
    }

    // =============================================================
    // Helper lokal: Ya / Tidak / kapitalisasi label lain
    // =============================================================
    if (!function_exists('id_yes')) {
        function id_yes($v){
            if ($v === null || trim((string)$v) === '') return '-';

            $t = strtolower(trim((string)$v));

            return match ($t) {
                'yes', 'ya', '1', 'true'     => 'Ya',
                'no', 'tidak', '0', 'false' => 'Tidak',
                '-'                          => '-',
                default                      => ucfirst($t), // 🔥 sedang → Sedang
            };
        }
    }


    // =============================================================
    // Ikon Lucide (alias map)
    // =============================================================
    if (!function_exists('lucide_map')) {
        function lucide_map(): array {
            return [
                'receipt'=>['receipt','file-text'],
                'id'=>['id-card','badge','hash'],
                'user'=>['user'],
                'calendar'=>['calendar'],
                'tag'=>['tag'],
                'building'=>['building-2','building'],
                'history'=>['book-open','history'],
                'stethoscope'=>['stethoscope'],
                'book'=>['book-text','book-open','book'],
                'syringe'=>['syringe'],
                'leaf'=>['leaf'],
                'activity'=>['activity','pulse'],
                'pill'=>['pill'],
                'dumbbell'=>['dumbbell'],
                'cigarette'=>['cigarette'],
                'coffee'=>['coffee'],
                'wine'=>['wine'],
                'moon'=>['moon'],
                'glasses'=>['glasses'],
                'factory'=>['factory'],
                'sun'=>['sun'],
                'flask'=>['flask-conical','flask-round'],
                'dna'=>['dna'],
                'biohazard'=>['biohazard','radiation'],
                'chair'=>['chair','armchair'],
                'users'=>['users','user-round'],
                'note'=>['sticky-note','note-text','note'],
                'heart-pulse'=>['heart-pulse','heart'],
                'weight'=>['weight','scale','scale-3d'],
                'ruler'=>['ruler'],
                'eye'=>['eye'],
                'palette'=>['palette'],
                'mic'=>['mic','mic-2'],
                'tooth'=>['tooth'],
                'lungs'=>['lungs'],
                'hand'=>['hand'],
                'more'=>['ellipsis','ellipsis-vertical'],
                'clipboard'=>['clipboard','clipboard-list'],
                'beaker'=>['beaker','flask-conical'],
                'bulb'=>['lightbulb'],
                'bar-chart'=>['bar-chart-3','bar-chart'],
                'wind'=>['wind'],
                'heart'=>['heart'],
            ];
        }
    }

    // =============================================================
    // Renderer SVG lucide()
    // =============================================================
    if (!function_exists('lucide')) {
        function lucide(string $key, int $size = 14, ?string $color = null): string {
            static $cache = [];

            $aliases    = lucide_map();
            $candidates = $aliases[$key] ?? [$key];

            foreach ($candidates as $name) {
                $cacheKey = "{$name}_{$size}_{$color}";
                if (isset($cache[$cacheKey])) {
                    return $cache[$cacheKey];
                }

                $path = public_path("assets/adminpage/pdf/lucide/{$name}.svg");
                if (!is_file($path)) continue;

                $svg = file_get_contents($path);

                // Normalisasi stroke
                $svg = preg_replace('/stroke="[^"]*"/', 'stroke="currentColor"', $svg);
                if (strpos($svg, 'stroke="') === false) {
                    $svg = str_replace('<svg', '<svg stroke="currentColor"', $svg);
                }

                // Set ukuran icon
                $svg = preg_replace(
                    '/<svg\b([^>]*)>/',
                    '<svg$1 width="'.$size.'" height="'.$size.'">',
                    $svg,
                    1
                );

                // Wrapper CSS
                $wrap = 'position: relative; top: 0.65em; right: 0.2em;';
                if ($color) {
                    $wrap .= ';color:'.$color;
                }

                $cache[$cacheKey] = '<span style="'.$wrap.'">'.$svg.'</span>';
                return $cache[$cacheKey];
            }

            return '';
        }
    }
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Medical Check-Up Report</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 14px;
            color: #1f2d3d;
        }

        /* ==== Page layout (header/footer fixed) ==== */
        @page {
            margin: 20px 28px 60px 28px;
        }

        .pdf-footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 40px;
            font-size: 10px;
            color: #7a8490;
        }

        .pdf-footer .pagenum:before {
            content: counter(page);
        }

        .pdf-footer .totalpages:before {
            content: counter(pages);
        }

        .content {
            padding-top: 0;
        }

        /* ==== RS PLUIT header style ==== */
        .rs-title {
            margin: 0 0 2px 0;
        }

        .rs-hospital {
            font-weight: 700;
            letter-spacing: .3px;
            font-size: 18px;
            text-transform: uppercase;
        }

        .rs-pluit {
            font-weight: 900;
            letter-spacing: 2px;
            font-size: 24px;
            margin-left: 6px;
            text-transform: uppercase;
        }

        .rs-sub {
            font-size: 11px;
            color: #2b3a48;
            margin: 0;
        }

        .rs-sub strong {
            font-weight: 700;
        }

        /* ==== Cards & tables ==== */
        .title {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .card {
            border: 1px solid #e6e8eb;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .card-header {
            background: #f3f6fb;
            border-bottom: 1px solid #e6e8eb;
            padding: 6px 10px;
            font-weight: 700;
        }

        .card-body {
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-sm th,
        .table-sm td {
            padding: 7px 8px;
            border: 1px solid #e1e5ea;
            vertical-align: top;
            text-align: left;
        }

        .kv {
            border: 0;
        }

        .kv th,
        .kv td {
            padding: 4px 0;
            border: 0;
            text-align: left;
        }

        .kv th {
            width: 210px;
            color: #556170;
        }

        .muted {
            color: #6c757d
        }

        .mb-2 {
            margin-bottom: 8px
        }

        .mb-3 {
            margin-bottom: 12px
        }

        .mt-1 {
            margin-top: 4px
        }

        .mt-2 {
            margin-top: 8px
        }

        .text-end {
            text-align: right
        }

        .doc-topline {
            height: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        /* ===== aturan global lama lu (biarin) ===== */
        .avoid-break,
        .avoid-break * {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .card,
        .card-header,
        .card-body,
        .table-sm,
        .table-sm tr,
        .kv {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .table-sm td,
        .table-sm th {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        /* ====== OVERRIDE KHUSUS KARTU GABUNGAN ====== */
        .no-keep,
        .no-keep * {
            page-break-inside: auto !important;
            break-inside: auto !important;
        }

        .no-keep .card-header {
            page-break-inside: avoid !important;
        }

        /* ===== Dokter Signature (Kanan Bawah) ===== */
        .doctor-sign {
            margin-top: 40px;
            width: 100%;
            text-align: right;
            font-size: 12px;
        }

        .doctor-sign .space-ttd {
            height: 70px;
            /* ruang ttd manual */
        }

        .hide-doctor-row {
            display: none;
        }

        /* ===== GRID 2 KOLOM KHUSUS KEBIASAAN ===== */
        .habit-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .habit-col {
            display: table-cell;
            vertical-align: top;
            padding-right: 10px;
        }

        .habit-col:last-child {
            padding-right: 0;
        }

        /* padding rapat biar hemat tempat */
        .habit-col table.table-sm th,
        .habit-col table.table-sm td {
            padding: 5px 6px !important;
            font-size: 12px !important;
            line-height: 14px !important;
        }

        /* ===== GRID 2 KOLOM KHUSUS PEMERIKSAAN FISIK ===== */
         .psyhical-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .psyhical-col {
            display: table-cell;
            vertical-align: top;
            padding-right: 10px;
        }

        .psyhical-col:last-child {
            padding-right: 0;
        }

        /* padding rapat biar hemat tempat */
        .psyhical-col table.table-sm th,
        .psyhical-col table.table-sm td {
            padding: 5px 6px !important;
            font-size: 12px !important;
            line-height: 14px !important;
        }

        /* indent sub-item */
        .sub-label {
            padding-left: 12px !important;
        }

        /* ====== PANJANGIN KERTAS PDF ====== */
        @page {
            size: 210mm auto;
            /* Lebar A4, tinggi mengikuti konten */
            margin: 20px 28px 35px 28px;
        }

        html,
        body {
            height: auto !important;
        }

        body {
            zoom: 0.84;
        }

        /* ====== FIX ICON ALIGNMENT (GLOBAL) ====== */
        .icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            vertical-align: middle !important;
        }

        /* supaya setiap TH/TD punya tinggi konsisten */
        .table-sm th,
        .table-sm td,
        .kv th,
        .kv td {
            line-height: 1.25rem !important;   /* 20px */
            vertical-align: middle !important;
        }

        /* khusus TH yang mengandung icon + text */
        th .icon-wrap {
            margin-right: 6px;
        }

        /* perbaiki tinggi minimum cell kiri */
        .kv th {
            height: 22px;
        }
    </style>
</head>
<body>
    <div class="content">
        {{--Data Pribadi + Riwayat Kesehatan ==== --}}
        <div class="card no-keep">
            <div class="card-header">
                {!! lucide('user',14,'#0ea5e9') !!} Identitas & Riwayat Kesehatan
            </div>

            <div class="card-body">
                {{-- Data Pribadi --}}
                <div class="mb-2" style="font-weight:700">Data Pribadi</div>
                <table class="kv mb-3">
                    <tr>
                        <th>{!! lucide('id',14,'#64748b') !!} Nomor Pasien</th>
                        <td>{{ sp(optional($patient)->patient_number ?? optional($patient)->id) }}</td>
                    </tr>
                    <tr>
                        <th>{!! lucide('user',14,'#64748b') !!} Nama Lengkap</th>
                        <td>{{ sp(optional($patient)->full_name) }}</td>
                    </tr>
                    <tr>
                        <th>{!! lucide('calendar',14,'#64748b') !!} Tanggal Lahir</th>
                        <td>{{ sp(optional($patient)->birth_date) }}</td>
                    </tr>
                    <tr>
                        <th>{!! lucide('tag',14,'#64748b') !!} Paket MCU</th>
                        <td>{{ sp(optional($pkg)->name) }}</td>
                    </tr>
                    <tr>
                        <th>{!! lucide('building',14,'#64748b') !!} Perusahaan</th>
                        <td>{{ sp(optional($patient->company ?? null)->name ?? $record->company_name) }}</td>
                    </tr>
                    {{-- <tr>
                        <th>{!! lucide('calendar',14,'#64748b') !!} Tanggal Pemeriksaan</th>
                        <td>{{ optional($record->created_at)->format('d/m/Y H:i') }}</td>
                    </tr> --}}
                </table>

                {{-- Riwayat Kesehatan (+ patch obat rutin) --}}
                <div class="mb-2" style="font-weight:700">Riwayat Kesehatan</div>
                <table class="table-sm mb-2">
                    <tbody>
                        <tr>
                            <th style="width:210px">{!! lucide('stethoscope',14,'#f97316') !!} Keluhan</th>
                            <td>{!! nl2br(e(sp($record->complaint))) !!}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('book',14,'#0ea5e9') !!} Riwayat Penyakit</th>
                            <td>{!! nl2br(e(sp($record->medical_history))) !!}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('syringe',14,'#ef4444') !!} Imunisasi</th>
                            <td>{!! nl2br(e(sp($record->immunization))) !!}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('leaf',14,'#16a34a') !!} Alergi</th>
                            <td>{!! nl2br(e(sp($record->allergy))) !!}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mb-2"><strong>{!! lucide('activity',14,'#0ea5e9') !!} Kebiasaan</strong></div>
                <div class="habit-grid">
                    <div class="habit-col">
                        <table class="table-sm mb-2 avoid-break">
                            <tbody>
                                <tr>
                                    <th style="width:210px">{!! lucide('cigarette',14,'#64748b') !!} Rokok</th>
                                    <td>{{ ($record->is_smoking ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                                </tr>

                                @if(($record->is_smoking ?? null) == 1)
                                    <tr>
                                        <th class="sub-label">└ Batang / Hari</th>
                                        <td>{{ sp($patientHistory->smoking_per_day) }}</td>
                                    </tr>
                                    <tr>
                                        <th class="sub-label">└ Kategori Perokok</th>
                                        {{-- <td>{{ sp($patientHistory->smoking_level) }}</td> --}}
                                        <td>{{ ucfirst(sp($patientHistory->smoking_level)) }}</td>

                                    </tr>
                                    <tr>
                                        <th class="sub-label">└ Jenis Rokok</th>
                                        <td>{{ sp($patientHistory->smoking_type) }}</td>
                                    </tr>
                                    <tr>
                                        <th class="sub-label">└ Merokok Sejak</th>
                                        <td>{{ sp($patientHistory->smoking_since) }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <th>{!! lucide('coffee',14,'#f59e0b') !!} Kopi</th>
                                    <td>{{ ($record->drinks_coffee ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                                </tr>

                                @if(($record->drinks_coffee ?? null) == 1)
                                    <tr>
                                        <th class="sub-label">└ Gelas / Hari</th>
                                        <td>{{ sp($record->coffee_per_day) }}</td>
                                    </tr>
                                @endif

                              <tr>
                            <th>{!! lucide('wine',14,'#ef4444') !!} Alkohol</th>
                            <td>{{ ($record->drinks_alcohol ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                        </tr>

                        @if(($record->drinks_alcohol ?? null) == 1)
                            <tr>
                                <th class="sub-label">└ Kebiasaan Minum Alkohol</th>
                                <td>{!! nl2br(e(sp($record->alcohol_per_day))) !!}</td>
                            </tr>
                        @endif

                            </tbody>
                        </table>
                    </div>

                    {{-- ✅ KOLOM KANAN: Obat, Olahraga, Tidur, Kacamata --}}
                    <div class="habit-col">
                        <table class="table-sm mb-2 avoid-break">
                            <tbody>
                                {{-- <th style="width:210px">{!! lucide('pill',14,'#ef4444') !!} Obat Rutin</th>
                                <td>
                                    {{ ($record->takes_medicine_regularly ?? null) == 1 ? 'Ya, ' : 'Tidak' }}
                                    @if(($record->takes_medicine_regularly ?? null) == 1 && !empty($record->medicine_since))
                                      {{ $record->medicine_name }}  ({{ $record->medicine_since }})
                                    @endif
                                </td> --}}
                                <tr>
                            <th>{!! lucide('pill',14,'#ef4444') !!} Obat Rutin</th>
                            <td>{{ ($record->takes_medicine_regularly ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                        </tr>

                        @if(($record->takes_medicine_regularly ?? null) == 1)
                        <tr>
                            <th class="sub-label">└ Jenis Obat</th>
                            <td>{{ sp($record->medicine_name) }}</td>
                        </tr>
                        <tr>
                            <th class="sub-label">└ Sejak</th>
                            <td>{{ sp($record->medicine_since) }}</td>
                        </tr>
                        @endif

                                <tr>
                                    <th>{!! lucide('dumbbell',14,'#16a34a') !!} Olahraga</th>
                                    <td>{{ ($record->exercises ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                                </tr>
                                @if(($record->exercises ?? null) == 1)
                                    <tr>
                                        <th class="sub-label">└ Frekuensi</th>
                                        <td>{{ sp($record->exercise_frequency) }}x /minggu</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>{!! lucide('moon',14,'#8b5cf6') !!} Lama Tidur</th>
                                    <td>{{ sp($patientHistory->sleep_hours) }} Jam</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('glasses',14,'#0ea5e9') !!} Kacamata</th>
                                    <td>{{ ($record->wears_glasses ?? null) == 1 ? 'Ya' : 'Tidak' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

               @php
                        // ===============================
                        // AMBIL DARI JSON work_environment
                        // ===============================
                        $w = [];

                        try {
                            $w = is_array($record->work_environment)
                                ? $record->work_environment
                                : json_decode($record->work_environment ?? '{}', true);
                        } catch (\Throwable $e) {
                            $w = [];
                        }

                        $w = is_array($w) ? $w : [];

                        // field yang kita anggap valid
                        $fields = ['physics','chemistry','biology','ergonomic','psychosocial','notes'];

                        // tampilkan section kalau minimal 1 field terisi & bukan "-"
                        $__show_work = false;
                        foreach ($fields as $f) {
                            $v = strtolower(trim((string)($w[$f] ?? '')));
                            if ($v !== '' && $v !== '-' && $v !== 'no') {
                                $__show_work = true;
                                break;
                            }
                        }
                    @endphp


                @if($__show_work)
                    <div class="mb-2">
                        <strong>{!! lucide('factory',14,'#64748b') !!} Keadaan Tempat Kerja</strong>
                    </div>
                    <table class="table-sm mb-2">
                        <tbody>
                            <tr>
                                <th style="width:210px">{!! lucide('sun',14,'#f59e0b') !!} Fisika</th>
                                <td>{{ id_yes(sp($w['physics'] ?? null)) }}</td>
                            </tr>
                            <tr>
                                <th>{!! lucide('flask',14,'#0ea5e9') !!} Kimia</th>
                                <td>{{ id_yes(sp($w['chemistry'] ?? null)) }}</td>
                            </tr>
                            <tr>
                                <th>{!! lucide('biohazard',14,'#ef4444') !!} Biologi</th>
                                <td>{{ id_yes(sp($w['biology'] ?? null)) }}</td>
                            </tr>
                            <tr>
                                <th>{!! lucide('chair',14,'#64748b') !!} Ergonomi</th>
                                <td>{{ id_yes(sp($w['ergonomic'] ?? null)) }}</td>
                            </tr>
                            <tr>
                                <th>{!! lucide('users',14,'#8b5cf6') !!} Psikososial</th>
                                <td>{{ id_yes(sp($w['psychosocial'] ?? null)) }}</td>
                            </tr>
                            <tr>
                                <th>{!! lucide('note',14,'#64748b') !!} Catatan</th>
                                <td>{{ id_yes(sp($w['notes'] ?? null)) }}</td>
                            </tr>
                        </tbody>
                    </table>
                @endif

                @php
                    // Format keluarga: pecah dengan delimiter ';' → baris-baris rapi
                    $familyRaw = (string)($record->family_disease_history ?? '');
                    $familyParts = array_filter(array_map('trim', preg_split('/\s*;\s*/', $familyRaw)));
                    $familyFormatted = implode("\n", $familyParts);
                @endphp
                <div class="mb-2"><strong>{!! lucide('users',14,'#8b5cf6') !!} Riwayat Penyakit Keluarga</strong></div>
                <div style="border:1px solid #e1e5ea; border-radius:6px; padding:8px;">
                    {!! nl2br(e(sp($familyFormatted))) !!}
                </div>
            </div>
        </div>

        {{-- Pemeriksaan Fisik --}}
        <div class="card">
            <div class="card-header">{!! lucide('stethoscope',14,'#f97316') !!} Tanda-tanda Vital (TTV) & Pemeriksaan Fisik</div>
            <div class="card-body">
                <div class="psyhical-grid">
                    <div class="psyhical-col">
                        <table class="table-sm mb-2 avoid-break">
                            <tbody>
                                <tr>
                                    <th style="width:210px">{!! lucide('heart-pulse',14,'#ef4444') !!} Tekanan Darah (mmHg)</th>
                                    <td>{{ sp(optional($exam)->blood_pressure ? optional($exam)->blood_pressure.' mmHg' : null) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('weight',14,'#64748b') !!} Berat Badan (kg)</th>
                                    <td>{{ optional($exam)->weight!==null ? $exam->weight.' kg' : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('ruler',14,'#64748b') !!} Tinggi Badan (cm)</th>
                                    <td>{{ optional($exam)->height!==null ? $exam->height.' cm' : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('bar-chart',14,'#8b5cf6') !!} BMI (kg/m²)</th>
                                    <td>{{ optional($exam)->bmi!==null ? $exam->bmi.' ('.sp(optional($exam)->bmi_status).')' : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="psyhical-col">
                        <table class="table-sm mb-2 avoid-break">
                            <tbody>
                                <tr>
                                    <th>{!! lucide('heart',14,'#ef4444') !!} Nadi (per menit)</th>
                                    <td>{{ optional($exam)->pulse!==null ? $exam->pulse.' per menit' : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('activity',14,'#0ea5e9') !!} Irama Nadi</th>
                                    <td>
                                        @php
                                            $rhythm = optional($exam)->pulse_rhythm;
                                        @endphp
                                        {{ $rhythm === 'regular' ? 'Teratur' : ($rhythm ? 'Tidak teratur' : '-') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('wind',14,'#0ea5e9') !!} Laju Pernapasan (per menit)</th>
                                    <td>{{ optional($exam)->respiration_rate!==null ? $exam->respiration_rate.' per menit' : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <table class="table-sm mb-2 avoid-break">
                            <tbody>
                                <tr>
                                    <th style="width:210px">{!! lucide('user',14,'#64748b') !!} Kepala</th>
                                    <td>{{ sp(optional($exam)->head) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('eye',14,'#0ea5e9') !!} Mata</th>
                                    <td>{{ sp(optional($exam)->eyes) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('mic',14,'#64748b') !!} THT</th>
                                    <td>{{ sp(optional($exam)->tht) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('tooth',14,'#64748b') !!} Gigi</th>
                                    <td>{{ sp(optional($exam)->teeth) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('user',14,'#64748b') !!} Leher</th>
                                    <td>{{ sp(optional($exam)->neck) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('activity',14,'#0ea5e9') !!} Dada</th>
                                    <td>{{ sp(optional($exam)->chest) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('heart',14,'#ef4444') !!} Jantung</th>
                                    <td>{{ sp(optional($exam)->heart) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('lungs',14,'#16a34a') !!} Paru</th>
                                    <td>{{ sp(optional($exam)->lungs) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('pill',14,'#ef4444') !!} Abdomen</th>
                                    <td>{{ sp(optional($exam)->abdomen) }}</td>
                                </tr>
                                  <tr>
                                    <th>{!! lucide('stethoscope',14,'#555555') !!} Genital</th>
                                    <td>{{ sp(optional($exam)->genital) }}</td>
                                </tr>

                                <tr>
                                    <th>{!! lucide('hand',14,'#64748b') !!} Anggota Gerak</th>
                                    <td>{{ sp(optional($exam)->extremities) }}</td>
                                </tr>
                                <tr>
                                    <th>{!! lucide('more',14,'#64748b') !!} Lain-lain</th>
                                    <td>{{ sp(optional($exam)->others) }}</td>
                                </tr>
                            </tbody>
                        </table>

                {{-- <table class="table-sm mb-2">
                    <tbody>
                        <tr>
                            <th style="width:210px">{!! lucide('heart-pulse',14,'#ef4444') !!} Tekanan Darah (mmHg)</th>
                            <td>{{ sp(optional($exam)->blood_pressure ? optional($exam)->blood_pressure.' mmHg' : null) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('weight',14,'#64748b') !!} Berat Badan (kg)</th>
                            <td>{{ optional($exam)->weight!==null ? $exam->weight.' kg' : '-' }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('ruler',14,'#64748b') !!} Tinggi Badan (cm)</th>
                            <td>{{ optional($exam)->height!==null ? $exam->height.' cm' : '-' }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('heart',14,'#ef4444') !!} Nadi (per menit)</th>
                            <td>{{ optional($exam)->pulse!==null ? $exam->pulse.' per menit' : '-' }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('activity',14,'#0ea5e9') !!} Irama Nadi</th>
                            <td>
                                @php
                                    $rhythm = optional($exam)->pulse_rhythm;
                                @endphp
                                {{ $rhythm === 'regular' ? 'Teratur' : ($rhythm ? 'Tidak teratur' : '-') }}
                            </td>
                        </tr>
                        <tr>
                            <th>{!! lucide('wind',14,'#0ea5e9') !!} Laju Pernapasan (per menit)</th>
                            <td>{{ optional($exam)->respiration_rate!==null ? $exam->respiration_rate.' per menit' : '-' }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('bar-chart',14,'#8b5cf6') !!} BMI (kg/m²)</th>
                            <td>{{ optional($exam)->bmi!==null ? $exam->bmi.' ('.sp(optional($exam)->bmi_status).')' : '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table-sm">
                    <tbody>
                        <tr>
                            <th style="width:210px">{!! lucide('user',14,'#64748b') !!} Kepala</th>
                            <td>{{ sp(optional($exam)->head) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('eye',14,'#0ea5e9') !!} Mata</th>
                            <td>{{ sp(optional($exam)->eyes) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('mic',14,'#64748b') !!} THT</th>
                            <td>{{ sp(optional($exam)->tht) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('tooth',14,'#64748b') !!} Gigi</th>
                            <td>{{ sp(optional($exam)->teeth) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('user',14,'#64748b') !!} Leher</th>
                            <td>{{ sp(optional($exam)->neck) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('activity',14,'#0ea5e9') !!} Dada</th>
                            <td>{{ sp(optional($exam)->chest) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('heart',14,'#ef4444') !!} Jantung</th>
                            <td>{{ sp(optional($exam)->heart) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('lungs',14,'#16a34a') !!} Paru</th>
                            <td>{{ sp(optional($exam)->lungs) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('pill',14,'#ef4444') !!} Abdomen</th>
                            <td>{{ sp(optional($exam)->abdomen) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('hand',14,'#64748b') !!} Ekstremitas</th>
                            <td>{{ sp(optional($exam)->extremities) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('more',14,'#64748b') !!} Lain-lain</th>
                            <td>{{ sp(optional($exam)->others) }}</td>
                        </tr>
                    </tbody>
                </table> --}}
            </div>
        </div>

        {{-- Kesimpulan --}}
        <div class="card avoid-break">
            <div class="card-header">{!! lucide('clipboard',14,'#0ea5e9') !!} Kesimpulan & Anjuran</div>
            <div class="card-body">
                <table class="table-sm mb-2">
                    <tbody>
                        <tr class="hide-doctor-row">
                            <th>{!! lucide('stethoscope',14,'#f97316') !!} Dokter</th>
                            <td>{{ sp(optional($doctor)->full_name) }}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('beaker',14,'#8b5cf6') !!} Kesimpulan</th>
                            <td>{!! nl2br(e(sp(optional($summary)->diagnoses))) !!}</td>
                        </tr>
                        <tr>
                            <th>{!! lucide('bulb',14,'#16a34a') !!} Saran</th>
                            <td>
                                @php
                                    $saran = $summary->other_suggestion
                                    ?? $summary->suggestions
                                    ?? '-';
                                @endphp

                                {!! nl2br(e(sp($saran))) !!}
                            </td>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- <div style="page-break-before: always;"></div> --}}

        {{-- ===== AREA SIGNATURE DOKTER (KANAN BAWAH) ===== --}}
        <div class="doctor-sign">
            <div>Jakarta, {{ now()->format('d-m-Y') }}</div>
            <div class="space-ttd"></div>
            <div>
                <strong>{{ sp(optional($doctor)->full_name) }}</strong>
            </div>
            <div>Dokter Medical Check-Up</div>
        </div>
    </div>

    {{-- ===== Footer ===== --}}
    <div class="pdf-footer">
        <table style="width:100%; border:0">
            <tr>
                <td class="muted"></td>
            </tr>
        </table>
    </div>
</body>
</html>
