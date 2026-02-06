<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class McuPackage extends Model
{
      use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'user_id',
        'is_active'
    ];
}
