<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McuSuggestionTemplate extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function template()
    {
        return $this->belongsTo(\App\Models\McuSuggestionTemplate::class, 'mcu_suggestion_template_id');
    }
}
