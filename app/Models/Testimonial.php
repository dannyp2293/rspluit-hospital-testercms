<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    // Status
    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'patient_name', 'patient_img_path', 'patient_comment',
        'diagnose', 'url_link', 'order_no', 'slug',
        'is_active', 'created_by', 'last_updated_by'
    ];

    public function getImage()
    {
        if ($this->patient_img_path) {
          return asset($this->patient_img_path);
        }

        // fallback berdasarkan gender
        return asset('assets/frontpage/img/patient.jpg');
    }
}
