<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverCommissionDue extends Model
{
    use HasFactory;

    protected $table = 'driver_commission_dues';

    protected $fillable = [
        'driver_id',
        'booking_id',
        'amount',
        'remaining',
        'status',
        'idempotency_key',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'amount' => 'decimal:2',
        'remaining' => 'decimal:2',
    ];
}
