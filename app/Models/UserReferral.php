<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReferral extends Model
{
    use HasFactory;

    protected $table = 'user_referrals';

    protected $fillable = [
        'user_id',
        'user_type',
        'referral_phone',
        'status',
        'complete_trip',
        'referral_code',
        'referred_user_id',
    ];

    protected $casts = [
        'complete_trip' => 'integer',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
