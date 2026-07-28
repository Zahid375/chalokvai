<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_no',
        'subject',
        'details',
        'priority',
        'status',
        'assigned_to',
        'created_by',
        'booking_id',
        'driver_id',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_no)) {
                $lastTicket = static::orderBy('id', 'desc')->first();
                $lastNumber = $lastTicket ? intval(str_replace('TKT-', '', $lastTicket->ticket_no)) : 0;
                $ticket->ticket_no = 'TKT-' . str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}
