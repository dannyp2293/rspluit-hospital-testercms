<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuPatientHistory extends Model
{
    protected $fillable = [
        'mcu_patient_id',
        'is_menstruating',
        'is_pregnant',
        'pregnancy_age',
        'wears_glasses',
        'used_drugs',
        'exercises',
        'exercise_frequency',
        'is_smoking',
        'smoking_level',
        'smoking_type',
        'smoking_since',
        'smoking_per_day',
        'drinks_coffee',
        'coffee_per_day',
        'drinks_alcohol',
        'alcohol_per_day',
        'alcohol_since',
        'was_hospitalized',
        'hospitalization_reason',
        'takes_medicine_regularly',
        'medicine_name',
        'medicine_since',
        'had_surgery',
        'surgery_date',
        'surgery_detail',
        'family_history_mother',
        'mother_disease',
        'family_history_father',
        'father_disease',
        'currently_sick',
        'current_complaint',
        'has_allergy',
        'allergy_detail',
        'immunization_history',
        'sleep_hours',
        'surgery_date_text'
    ];
}
