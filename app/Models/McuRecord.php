<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuRecord extends Model
{
    protected $fillable = [
        'mcu_patient_id',
        'mcu_package_id',
        'company_name',
        'examination_date',
        'complaint',
        'medical_history',
        'immunization',
        'allergy',
        'habits',
        'work_environment',
        'family_disease_history',
        'user_id',

        // Female-only
        'is_menstruating',
        'is_pregnant',
        'pregnancy_age',

        // General
        'wears_glasses',
        'used_drugs',

        // Lifestyle
        'exercises',
        'exercise_frequency',
        'is_smoking',
        'smoking_per_day',
        'drinks_coffee',
        'coffee_per_day',
        'drinks_alcohol',
        'alcohol_per_day',
        'alcohol_since',

        // Medical history
        'was_hospitalized',
        'hospitalization_reason',
        'takes_medicine_regularly',
        'medicine_name',
        'medicine_since',
        'had_surgery',
        'surgery_date',
        'surgery_detail',

        // Family history
        'family_history_mother',
        'mother_disease',
        'family_history_father',
        'father_disease',

        // Current condition
        'currently_sick',
        'current_complaint',
        'has_allergy',
        'allergy_detail',

        // Free text
        'immunization_history'
    ];

    public function patient()
    {
        return $this->belongsTo(McuPatient::class, 'mcu_patient_id');
    }

    public function examination()
    {
        return $this->hasOne(McuExamination::class, 'mcu_record_id');
    }

    public function summary()
    {
        return $this->hasOne(McuSummary::class);
    }

    public function package()
    {
        return $this->belongsTo(McuPackage::class, 'mcu_package_id');
    }

    public function doctor()
    {
        return $this->belongsTo(\App\Models\Doctor::class, 'doctor_id');
    }

    public function patientHistory()
    {
        return $this->hasOne(McuPatientHistory::class, 'mcu_patient_id', 'mcu_patient_id')
            ->latestOfMany();
    }
}
