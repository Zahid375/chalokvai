<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'role', // 'customer' or 'driver'
        'score', // 0.0 - 5.0
        'feedback',
        'booking_id',
        'reviewer_id',
        'updated_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
