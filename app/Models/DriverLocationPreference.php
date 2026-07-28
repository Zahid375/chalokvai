<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocationPreference extends Model
{
    use HasFactory;
    protected $fillable = [
        'driver_id',
        'from_location',
        'to_location',
        'priority',
        'from_place_id',
        'from_bbox',
        'from_geojson',
        'from_geom',
        'to_place_id',
        'to_bbox',
        'to_geojson',
        'to_geom',
    ];

    protected $casts = [
        'from_bbox' => 'array',
        'from_geojson' => 'array',
        'to_bbox' => 'array',
        'to_geojson' => 'array',
    ];

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
