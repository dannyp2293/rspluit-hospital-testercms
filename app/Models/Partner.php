<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Partner extends Model
{
    use HasFactory, SoftDeletes;

    const GUARANTOR = 'PENJAMIN';

    protected $fillable = [
        'partner_name',
        'partner_image',
        'partner_type',
        'order_no',
        'created_by',
        'last_updated_by',
    ];

    /**
     * Relasi ke user yang membuat
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke user yang terakhir mengupdate
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    public function getImage()
    {
        return asset($this->partner_image);
    }
}
