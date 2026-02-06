<?php

namespace App\Imports;

use App\Models\McuPatient;
use App\Models\McuPatientHistory;
use App\Models\McuPackage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class McuEmployeeImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // skip header row
        $rows = $rows->skip(1);

        foreach ($rows as $row) {

            // ============================================
            // CLEANING & NORMALIZATION
            // ============================================

            $full_name   = trim($row[1] ?? '') ?: '-';
            $gender_text = strtoupper(trim($row[2] ?? ''));
            $dob = $this->parseDate($row[3] ?? null);
            $nik         = trim($row[10] ?? null);
            $religion    = trim($row[11] ?? null) ?: '-';
            $address     = trim($row[12] ?? null) ?: '-';
            $kelurahan   = trim($row[13] ?? null) ?: '-';
            $kecamatan   = trim($row[14] ?? null) ?: '-';
            $kota        = trim($row[15] ?? null) ?: '-';
            $provinsi    = trim($row[16] ?? null) ?: '-';
            $mcu_plan    = trim($row[7] ?? null);

            // Lifestyle
            $kacamata = strtoupper(trim($row[17] ?? ''));
            $olahraga = strtoupper(trim($row[18] ?? ''));
            $merokok  = strtoupper(trim($row[19] ?? ''));
            $kopi     = strtoupper(trim($row[20] ?? ''));
            $alkohol  = strtoupper(trim($row[21] ?? ''));

            // ============================================
            // CONVERT GENDER
            // ============================================
            $gender = null;

            if (in_array($gender_text, ['LAKI-LAKI', 'LAKI LAKI', 'L', 'PRIA', 'MALE', 'M'], true)) {
                $gender = 'male';
            }

            if (in_array($gender_text, ['PEREMPUAN', 'P', 'WANITA', 'FEMALE', 'F'], true)) {
                $gender = 'female';
            }

            if (!$gender) continue;

            // ============================================
            // WILAYAH → GET ID (DENGAN MAPPING BARU)
            // ============================================
            $province_id = $this->findProvinceId($provinsi);
            $city_id     = $this->findCityId($kota);
            $district_id = $this->findDistrictId($kecamatan, $city_id);

            // ============================================
            // MCU PACKAGE
            // ============================================
            $mcu_package_id = null;
            if ($mcu_plan) {
                $pkg = McuPackage::where('name', 'like', "%$mcu_plan%")->first();
                if ($pkg) {
                    $mcu_package_id = $pkg->id;
                }
            }

            // ============================================
            // PATIENT INSERT
            // ============================================
            $patient = McuPatient::create([
                'patient_number'  => $this->generatePatientNumber(),
                'full_name'       => $full_name ?: '-',
                'nik'             => $nik ?: null,
                'phone'           => '-',
                'birth_place'     => '-',
                'birth_date'      => $dob ?: null,
                'gender'          => $gender,
                'marital_status'  => null,
                'religion'        => $religion ?: '-',
                'address'         => $address ?: '-',
                'province_id'     => $province_id,
                'city_id'         => $city_id,
                'district_id'     => $district_id,
                'village_id'      => null,
                'company_id'      => null,
                'mcu_package_id'  => $mcu_package_id,
            ]);

            // ============================================
            // LIFESTYLE HISTORY
            // ============================================
            $history = new McuPatientHistory();
            $history->mcu_patient_id = $patient->id;
            $history->wears_glasses  = $this->yn($kacamata);
            $history->exercises      = $this->yn($olahraga);
            $history->is_smoking     = $this->yn($merokok);
            $history->drinks_coffee  = $this->yn($kopi);
            $history->drinks_alcohol = $this->yn($alkohol);

            $history->save();
        }
    }

    // ===================================================
    // YES/NO CONVERTER
    // ===================================================
    private function yn($value)
    {
        return in_array($value, ['YA', 'YES', 'Y'], true)
            ? 1
            : (in_array($value, ['TIDAK', 'NO', 'N'], true) ? 0 : null);
    }

    // ===================================================
    // WILAYAH NORMALIZER
    // ===================================================

    private function normalizeCity($name)
    {
        $name = strtolower(trim($name));

        $map = [
            'tangerang'             => 'kota tangerang',
            'kota tangerang'        => 'kota tangerang',
            'tangerang selatan'     => 'kota tangerang selatan',
            'tangsel'               => 'kota tangerang selatan',
            'jakarta selatan'       => 'kota jakarta selatan',
            'jaksel'                => 'kota jakarta selatan',
            'jakarta timur'         => 'kota jakarta timur',
            'jakarta barat'         => 'kota jakarta barat',
            'jakarta pusat'         => 'kota jakarta pusat',
            'jakarta utara'         => 'kota jakarta utara',
            'bogor'                 => 'kota bogor',
            'depok'                 => 'kota depok',
        ];

        return $map[$name] ?? $name;
    }

    private function normalizeDistrict($name)
    {
        return strtolower(trim($name));
    }

    private function findProvinceId($name)
    {
        if (!$name) return null;
        return DB::table('provinces')
            ->whereRaw('LOWER(name) = ?', strtolower($name))
            ->value('id');
    }

    private function findCityId($name)
    {
        if (!$name) return null;

        $normalized = $this->normalizeCity($name);

        // exact match first
        $city = DB::table('cities')
            ->whereRaw('LOWER(name) = ?', strtolower($normalized))
            ->value('id');

        if ($city) return $city;

        // fallback LIKE
        return DB::table('cities')
            ->whereRaw('LOWER(name) LIKE ?', '%' . strtolower($normalized) . '%')
            ->value('id');
    }

    private function findDistrictId($name, $city_id = null)
    {
        if (!$name) return null;

        $normalized = $this->normalizeDistrict($name);

        // exact match district name
        $district = DB::table('districts')
            ->whereRaw('LOWER(name) = ?', $normalized)
            ->value('id');

        if ($district) return $district;

        // fallback LIKE
        return DB::table('districts')
            ->whereRaw('LOWER(name) LIKE ?', '%' . $normalized . '%')
            ->value('id');
    }

    // ===================================================
    // PATIENT NUMBER GENERATOR
    // ===================================================
    private function generatePatientNumber()
    {
        $prefix = 'MCR/' . now()->format('Ymd') . '/';

        $lastNumber = McuPatient::whereDate('created_at', now())
            ->where('patient_number', 'like', $prefix . '%')
            ->orderBy('patient_number', 'desc')
            ->first();

        if ($lastNumber && preg_match('/\d+$/', $lastNumber->patient_number, $matches)) {
            $newIncrement = str_pad(((int) $matches[0]) + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newIncrement = '00001';
        }

        return $prefix . $newIncrement;
    }

    private function parseDate($value)
    {
        if (!$value) {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                    ->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        $val = trim($value);

        if (strtolower($val) === 'date of birth') {
            return null;
        }

        if (strtotime($val)) {
            return date('Y-m-d', strtotime($val));
        }

        return null;
    }
}
