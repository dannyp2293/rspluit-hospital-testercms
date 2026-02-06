<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuExamination extends Model
{
    protected $fillable = [
        'mcu_record_id',
        'weight',
        'height',
        'blood_pressure',
        'pulse',
        'pulse_rhythm',
        'respiration_rate',
        'bmi',
        'bmi_status',
        'head',
        'eyes',
        'tht',
        'eye_right',
        'eye_left',
        'color_blind',
        'throat',
        'teeth',
        'neck',
        'chest',
        'heart',
        'lungs',
        'abdomen',
        'genital',
        'extremities',
        'others',
        'pulse_rhythm',
        'user_id'
    ];

    public function record()
    {
        return $this->belongsTo(McuRecord::class, 'mcu_record_id');
    }
}
