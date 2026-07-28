<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenaltySetting extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'amount',
        'is_active',
    ];
}
