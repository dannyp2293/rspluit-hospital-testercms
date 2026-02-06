<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'is_open_ended' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'location',
        'is_active',
        'is_open_ended',
        'order_no',
        'note',
        'medinfras_operational_time_code',
        'session',
        'is_available_online_appointment'
    ];

    /**
     * Relasi: Jadwal ini dimiliki oleh satu dokter.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
