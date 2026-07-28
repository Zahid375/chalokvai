<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverDocument extends Model
{
    protected $fillable = ['driver_id', 'type', 'file_path', 'status', 'admin_notes'];

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
