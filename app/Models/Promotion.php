<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use HasFactory, SoftDeletes;

     // Status
     const ACTIVE = 1;
     const INACTIVE = 0;

    protected $fillable = [
        'path',
        'title',
        'subtitle',
        'url_link',
        'order_no',
        'is_active',
        'start_date',
        'end_date',
        'slug',
        'created_by',
        'last_updated_by',
    ];

    public function getImage()
    {
        return asset($this->path);
    }

    public function getEndDate()
    {
        return date('d M Y', strtotime($this->end_date));
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }
}

