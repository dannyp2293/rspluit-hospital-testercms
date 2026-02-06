<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientQuestion extends Model
{
    use SoftDeletes;

    // Status
    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'patient_name', 'patient_email', 'patient_phone_no',
        'patient_gender', 'patient_date_of_birth', 'question_text',
        'is_allow_published', 'last_updated_by', 'is_allow_publish_by_admin'
    ];
}
