<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusRule extends Model
{
    use HasFactory;

    protected $table = 'bonus_rules';

    protected $fillable = [
        'name', 'description', 'type', 'threshold', 'period_days', 'number_of_rides', 'reward_type', 'reward_amount', 'active', 'meta', 'expires_at', 'activated_at'
    ];

    protected $casts = [
        'threshold' => 'decimal:2',
        'reward_amount' => 'decimal:2',
        'active' => 'boolean',
        'meta' => 'array',
    ];
    protected $dates = [
        'expires_at'
    ];
}
