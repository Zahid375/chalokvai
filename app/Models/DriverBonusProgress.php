<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverBonusProgress extends Model
{
    use HasFactory;

    protected $table = 'driver_bonus_progress';

    protected $fillable = [
        'driver_id',
        'bonus_rule_id',
        'current_value',
        'percent',
        'meta',
        'status',
        'window_start',
        'window_end',
        'expires_at',
        'credited_at',
        'reward_transaction_id',
    ];

    protected $casts = [
        'current_value' => 'decimal:2',
        'percent' => 'integer',
        'meta' => 'array',
        'window_start' => 'datetime',
        'window_end' => 'datetime',
        'expires_at' => 'datetime',
        'credited_at' => 'datetime',
    ];

    public function bonusRule()
    {
        return $this->belongsTo(BonusRule::class, 'bonus_rule_id');
    }
}


