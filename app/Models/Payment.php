<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaymentAttempt;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'amount',
        'currency',
        'provider',
        'provider_payment_id',
        'status',
        'authorized_at',
        'captured_at',
        'refunded_at',
        'attempt_id',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'float',
        'authorized_at' => 'datetime',
        'captured_at' => 'datetime',
        'refunded_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Payment may have multiple attempts (authorizations/charges).
     */
    public function attempts()
    {
        return $this->hasMany(PaymentAttempt::class);
    }
}
