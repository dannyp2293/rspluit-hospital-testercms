<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuSummary extends Model
{
    protected $fillable = [
        'mcu_record_id',
        'diagnoses',
        'suggestions',
        'other_suggestion',
        'doctor_id',
        'summary_date',
        'mcu_suggestion_template_id',
        'user_id'
    ];

    public function record()
    {
        return $this->belongsTo(McuRecord::class, 'mcu_record_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function template()
{
    return $this->belongsTo(\App\Models\McuSuggestionTemplate::class, 'mcu_suggestion_template_id');
}
}
