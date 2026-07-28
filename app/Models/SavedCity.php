<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedCity extends Model
{
    protected $table = 'saved_cities';

    protected $fillable = [
        'place_id', 'name', 'bbox', 'geojson', 'source', 'geom'
    ];

    protected $casts = [
        'bbox' => 'array',
        'geojson' => 'array',
    ];
    
}


