<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAttempt extends Model
{
    protected $fillable = [
        'payment_id',
        'booking_id',
        'user_id',
        'provider',
        'provider_attempt_id',
        'type', // 'authorization'|'capture'|'refund'|'void'
        'status', // 'pending'|'authorized'|'succeeded'|'failed'|'void'
        'amount',
        'currency',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'float',
        'metadata' => 'array',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
