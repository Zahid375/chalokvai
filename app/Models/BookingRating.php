<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingRating extends Model
{
    protected $table = 'booking_ratings';
    protected $fillable = [
        'booking_id', 'rating', 'feedback', 'created_by_type', 'created_by_id'
    ];
}
