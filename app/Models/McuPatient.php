<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuPatient extends Model
{
    protected $fillable = [
        'patient_number',
        'full_name',
        'nik',
        'phone',
        'address',
        'birth_place',
        'birth_date',
        'gender',
        'marital_status',
        'religion',
        'occupation',
        'province_id',
        'city_id',
        'district_id',
        'village_id',
        'company_id',
        'mcu_package_id'
    ];

    public function mcuPackage()
    {
        return $this->belongsTo(McuPackage::class, 'mcu_package_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function latestRecord()
    {
        return $this->hasOne(McuRecord::class)->latestOfMany();
    }

    public function patientHistory()
    {
        return $this->hasOne(McuPatientHistory::class, 'mcu_patient_id', 'id');
    }
}
