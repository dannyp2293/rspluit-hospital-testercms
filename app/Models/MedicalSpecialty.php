<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalSpecialty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name_id',
        'name_en',
        'medinfras_service_unit_code',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}
