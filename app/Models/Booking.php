<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'service_type',
        'trip_type',
        'city',
        'city_id',
        'pickup_time',
        'hours',
        'daily_hours',
        'dates',
        'departure_date',
        'arrival_date',
        'car_type',
        'pricing_tier',
        'pickup_location',
        'destination',
        'customer_name',
        'customer_phone',
        'payment_method',
        'coupon',
        'email',
        'special_requests',
        'booking_status',
        'driver_id',
        'assigned_at',
        'picked_up_at',
        'in_progress_at',
        'cancelled_at',
        'completed_at',
        'payment_status',
        'estimated_fare',
        'actual_fare',
        'user_id',
        'created_by',
        'source',
        'currency',
        'public_code',
        'ride_rating',
        'feedback',
        'otp_code',
        'pickup_pin',
        'completion_pin',
    ];

    /**
     * Scope a query to only include pending, unassigned bookings.
     */
    public function scopePendingUnassigned($query)
    {
        return $query->where('booking_status', 'pending')
            ->whereNull('driver_id');
    }

    protected $casts = [
        'dates' => 'array',
        'pickup_time' => 'datetime',
        'departure_date' => 'datetime',
        'arrival_date' => 'datetime',
        'assigned_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'in_progress_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function penalties()
    {
        return $this->hasMany(UserPenalty::class, 'booking_id');
    }
}
