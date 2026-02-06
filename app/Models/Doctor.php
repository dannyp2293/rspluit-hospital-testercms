<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    // Status
    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'full_name',
        'description',
        'legal_name',
        'gender',
        'medical_specialty_id',
        'photo_path',
        'is_active',
        'order_no',
        'profile_detail',
        'slug',
        'medinfras_doctor_code',
        'is_available_online_appointment'
    ];

    public function scopeSearch($query, $request)
    {
        return $query->when($request->input('legal_name'), function ($query, $legal_name) {
            $query->whereRaw("LOWER(legal_name) like?", ['%'. strtolower($legal_name). '%']);
        })
        ->when($request->medical_specialty, function ($query, $medical_specialty_id) {
            $query->where('medical_specialty_id', $medical_specialty_id);
        });
    }

    public function scopeSearchByAlphabet($query, $request)
    {
        return $query->whereRaw("LOWER(legal_name) like?", [strtolower($request->letter_name). '%']);
    }

    /**
     * Relasi ke spesialisasi dokter.
     */
    public function specialty()
    {
        return $this->belongsTo(MedicalSpecialty::class, 'medical_specialty_id');
    }

    public function getImage()
    {
      if ($this->photo_path) {
        return asset($this->photo_path);
      }

      // fallback berdasarkan gender
      return $this->gender == 'female'
        ? asset('assets/frontpage/img/doctors/default-female.jpg')
        : asset('assets/frontpage/img/doctors/default-male.jpg');
    }

    public function isOnLeaveToday(): bool
    {
        return $this->leaves->contains(function ($leave) {
            $today = Carbon::today();
            return $leave->is_active &&
               $leave->start_date <= $today &&
               $leave->end_date >= $today;
        });
    }

    public function getToday()
    {
        return Carbon::parse('2025-03-01');
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function leaves()
    {
        return $this->hasMany(DoctorLeave::class);
    }
}
