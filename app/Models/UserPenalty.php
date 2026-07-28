<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPenalty extends Model
{
    protected $fillable = [
        'user_id',
        'penalty_setting_id',
        'booking_id',
        'amount',
        'is_paid',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penaltySetting()
    {
        return $this->belongsTo(PenaltySetting::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
