<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancellationReason extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason',
        'type',
        'is_active',
        'apply_penalty',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'apply_penalty' => 'boolean',
    ];

    /**
     * Scope for active reasons
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for applying penalty
     */
    public function scopeApplyPenalty($query)
    {
        return $query->where('apply_penalty', true);
    }

    /**
     * Scope for specific type (customer/driver)
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}
