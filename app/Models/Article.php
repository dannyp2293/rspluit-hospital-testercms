<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

     // Status
     const ACTIVE = 1;
     const INACTIVE = 0;

    protected $fillable = [
        'title', 'content', 'image_path',
        'is_active', 'created_by', 'last_updated_by', 'slug'
    ];

    public function getImage()
    {
        return asset($this->image_path);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getMonth()
    {
        return date('M', strtotime($this->created_at));
    }

    public function getDate()
    {
        return date('d', strtotime($this->created_at));
    }
}
