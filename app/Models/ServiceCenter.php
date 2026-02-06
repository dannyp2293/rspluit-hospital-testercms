<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceCenter extends Model
{
    use SoftDeletes;

    // Status
    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'name', 'img_path', 'notes', 'url_link',
        'order_no', 'is_active', 'created_by',
        'last_updateed_by', 'slug'
    ];

    public function getImage()
    {
        return asset($this->img_path);
    }
}
