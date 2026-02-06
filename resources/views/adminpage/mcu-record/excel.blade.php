<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Pasien</th>
            <th>Nama Pasien</th>
            <th>NIK</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Perusahaan</th>
            <th>Paket MCU</th>

            <th>Tanggal Pemeriksaan</th>
            <th>Keluhan</th>
            <th>Riwayat Penyakit</th>
            <th>Alergi</th>
            <th>Imunisasi</th>
            <th>Lingkungan Kerja</th>
            <th>Kebiasaan</th>
            <th>Riwayat Penyakit Keluarga</th>

            {{-- Pemeriksaan Fisik --}}
            <th>BB (kg)</th>
            <th>TB (cm)</th>
            <th>TD</th>
            <th>Nadi</th>
            <th>Irama Nadi</th>
            <th>RR</th>
            <th>BMI</th>
            <th>Status BMI</th>
            <th>Kepala</th>
            <th>Mata</th>
            <th>THT</th>
            <th>Gigi</th>
            <th>Leher</th>
            <th>Dada</th>
            <th>Jantung</th>
            <th>Paru</th>
            <th>Abdomen</th>
            <th>Genital</th>
            <th>Ekstremitas</th>
            <th>Lain-lain</th>

            {{-- Ringkasan Dokter --}}
            <th>Tanggal Ringkasan</th>
            <th>Dokter</th>
            <th>Diagnosa</th>
            <th>Saran</th>

            {{-- Riwayat Pasien --}}
            <th>Menstruasi</th>
            <th>Hamil</th>
            <th>Usia Kehamilan</th>
            <th>Kacamata</th>
            <th>Pakai Narkoba</th>
            <th>Olahraga</th>
            <th>Frekuensi Olahraga</th>
            <th>Merokok</th>
            <th>Bungkus/Hari</th>
            <th>Kategori Rokok</th>
            <th>Jenis Rokok</th>
            <th>Sejak Rokok</th>
            <th>Kopi</th>
            <th>Gelas/Hari Kopi</th>
            <th>Alkohol</th>
            <th>Gelas/Hari Alkohol</th>
            <th>Sejak Alkohol</th>
            <th>Pernah Dirawat</th>
            <th>Alasan Rawat</th>
            <th>Minum Obat Rutin</th>
            <th>Nama Obat</th>
            <th>Sejak Obat</th>
            <th>Pernah Operasi</th>
            <th>Tanggal Operasi</th>
            <th>Detail Operasi</th>
            <th>Riwayat Ibu</th>
            <th>Penyakit Ibu</th>
            <th>Riwayat Ayah</th>
            <th>Penyakit Ayah</th>
            <th>Sakit Sekarang</th>
            <th>Keluhan Sekarang</th>
            <th>Alergi</th>
            <th>Detail Alergi</th>
            <th>Riwayat Imunisasi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($patients as $i => $p)
            @php
                $r   = $p->latestRecord;
                $ex  = $r?->examination;
                $sum = $r?->summary;
                $ph  = $p->patientHistory;

                // ===== Kebiasaan =====
                $habitsText = '-';
                if (!empty($r?->habits)) {
                    $hab = is_array($r->habits) ? $r->habits : json_decode($r->habits, true);
                    if (is_array($hab)) {
                        $pairs = [];
                        if (!empty($hab['exercise'])) $pairs[] = "Olahraga: {$hab['exercise']}";
                        if (isset($hab['is_smoking'])) $pairs[] = "Merokok: " . ($hab['is_smoking'] ? 'Ya' : 'Tidak');
                        if (!empty($hab['coffee'])) $pairs[] = "Kopi: {$hab['coffee']}";
                        if (!empty($hab['alcohol'])) $pairs[] = "Alkohol: {$hab['alcohol']}";
                        $habitsText = count($pairs) ? implode(', ', $pairs) : '-';
                    }
                }

                // ===== Lingkungan Kerja =====
                $workText = '-';
                if (!empty($r?->work_environment)) {
                    $work = is_array($r->work_environment)
                        ? $r->work_environment
                        : json_decode($r->work_environment, true);
                    if (is_array($work)) {
                        $pairs = [];
                        foreach ($work as $k => $v) {
                            if (!empty($v)) $pairs[] = ucfirst($k) . ": {$v}";
                        }
                        $workText = count($pairs) ? implode(', ', $pairs) : '-';
                    }
                }
            @endphp

            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->patient_number ?? '-' }}</td>
                <td>{{ $p->full_name ?? '-' }}</td>
                <td>{{ $p->nik ?? '-' }}</td>
                <td>{{ $p->gender ?? '-' }}</td>
                <td>{{ $p->birth_date ?? '-' }}</td>

                {{--  FIX 1: company null-safe --}}
                <td>{{ optional($p->company)->name ?? '-' }}</td>

                {{--  FIX 2: package null-safe --}}
                <td>{{ optional($p->mcuPackage)->name ?? '-' }}</td>

                <td>{{ $r?->examination_date ?? '-' }}</td>
                <td>{{ $r?->complaint ?? '-' }}</td>
                <td>{{ $r?->medical_history ?? '-' }}</td>
                <td>{{ $r?->allergy ?? '-' }}</td>
                <td>{{ $r?->immunization ?? '-' }}</td>
                <td>{{ $workText }}</td>
                <td>{{ $habitsText }}</td>
                <td>{{ $r?->family_disease_history ?? '-' }}</td>

                {{-- Pemeriksaan Fisik --}}
                <td>{{ $ex?->weight ?? '' }}</td>
                <td>{{ $ex?->height ?? '' }}</td>
                <td>{{ $ex?->blood_pressure ?? '' }}</td>
                <td>{{ $ex?->pulse ?? '' }}</td>
                <td>{{ $ex?->pulse_rhythm ?? '' }}</td>
                <td>{{ $ex?->respiration_rate ?? '' }}</td>
                <td>{{ $ex?->bmi ?? '' }}</td>
                <td>{{ $ex?->bmi_status ?? '' }}</td>
                <td>{{ $ex?->head ?? '' }}</td>
                <td>{{ $ex?->eyes ?? '' }}</td>
                <td>{{ $ex?->tht ?? '' }}</td>
                <td>{{ $ex?->teeth ?? '' }}</td>
                <td>{{ $ex?->neck ?? '' }}</td>
                <td>{{ $ex?->chest ?? '' }}</td>
                <td>{{ $ex?->heart ?? '' }}</td>
                <td>{{ $ex?->lungs ?? '' }}</td>
                <td>{{ $ex?->abdomen ?? '' }}</td>
                <td>{{ $ex?->genital ?? '' }}</td>
                <td>{{ $ex?->extremities ?? '' }}</td>
                <td>{{ $ex?->others ?? '' }}</td>

                {{-- Ringkasan Dokter --}}
                <td>{{ $sum?->summary_date ?? '' }}</td>

                {{--  FIX 3: doctor null-safe --}}
                <td>{{ $sum?->doctor?->full_name ?? '' }}</td>

                <td>{{ $sum?->diagnoses ?? '' }}</td>
                <td>{{ $sum?->suggestions ?? '' }}</td>

                {{-- Riwayat Pasien --}}
                <td>{{ $ph?->is_menstruating ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->is_pregnant ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->pregnancy_age ?? '' }}</td>
                <td>{{ $ph?->wears_glasses ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->used_drugs ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->exercises ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->exercise_frequency ?? '' }}</td>
                <td>{{ $ph?->is_smoking ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->smoking_per_day ?? '' }}</td>
                <td>{{ $ph?->smoking_level ?? '' }}</td>
                <td>{{ $ph?->smoking_type ?? '' }}</td>
                <td>{{ $ph?->smoking_since ?? '' }}</td>
                <td>{{ $ph?->drinks_coffee ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->coffee_per_day ?? '' }}</td>
                <td>{{ $ph?->drinks_alcohol ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->alcohol_per_day ?? '' }}</td>
                <td>{{ $ph?->alcohol_since ?? '' }}</td>
                <td>{{ $ph?->was_hospitalized ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->hospitalization_reason ?? '' }}</td>
                <td>{{ $ph?->takes_medicine_regularly ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->medicine_name ?? '' }}</td>
                <td>{{ $ph?->medicine_since ?? '' }}</td>
                <td>{{ $ph?->had_surgery ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->surgery_date ?? '' }}</td>
                <td>{{ $ph?->surgery_detail ?? '' }}</td>
                <td>{{ $ph?->family_history_mother ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->mother_disease ?? '' }}</td>
                <td>{{ $ph?->family_history_father ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->father_disease ?? '' }}</td>
                <td>{{ $ph?->currently_sick ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->current_complaint ?? '' }}</td>
                <td>{{ $ph?->has_allergy ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $ph?->allergy_detail ?? '' }}</td>
                <td>{{ $ph?->immunization_history ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
