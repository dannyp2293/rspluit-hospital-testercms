<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorAppointment extends Model
{
    use SoftDeletes;

    // Status
    const OPEN = 'open';
    const CLOSE = 'close';
    const PENDING = 'pending';

    // Payer Type
    const PRIVATE = 'private';
    const INSURANCE = 'insurance';
    const CORPORATE = 'corporate';

    protected $fillable = [
        'doctor_id', 'doctor_schedule_id', 'patient_name',
        'birth_date', 'phone_number', 'email', 'visit_date',
        'visit_hour', 'status', 'payer_type', 'nik',
        'mrn', 'medicalno', 'medinfras_appointment_no',
        'gender', 'queue_no'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
