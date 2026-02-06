<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingMetaSeo extends Model
{
    protected $fillable = [
        'meta_description', 'canonical_url',
        'open_graph_title', 'open_graph_description',
        'open_graph_image', 'open_graph_url',
        'open_graph_type', 'last_updated_by'
    ];
}
