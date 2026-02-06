<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slider extends Model
{
    use SoftDeletes;

    // Status
    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'path','mobile_path', 'title', 'subtitle',
        'url_link', 'order_no', 'is_active',
        'created_by', 'last_updated_by'
    ];

    public function getImage()
    {
      if ($this->path) {
        return asset($this->path);
      }

      // fallback berdasarkan gender
      return asset('assets/frontpage/img/no-img.png');
    }

    public function getMobileImage()
    {
      if ($this->mobile_path) {
        return asset($this->mobile_path);
      }

      // fallback berdasarkan gender
      return asset('assets/frontpage/img/no-image.png');
    }
}
