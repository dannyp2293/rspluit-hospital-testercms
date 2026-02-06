<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class NationalHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'holiday_date',
        'description',
        'is_active',
    ];
}
