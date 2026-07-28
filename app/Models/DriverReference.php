<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverReference extends Model
{
    protected $fillable = [
        'driver_id',
        'name',
        'relation',
        'contact_number',
        'reference_number',
        'status',
        'admin_notes',
    ];

    /**
     * Get the driver that owns this reference.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Scope to get references by status
     */
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    /**
     * Scope to get references by status
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if this reference is verified
     */
    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }
}
