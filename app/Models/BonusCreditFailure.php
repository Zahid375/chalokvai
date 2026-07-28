<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusCreditFailure extends Model
{
    use HasFactory;

    protected $table = 'bonus_credit_failures';

    protected $fillable = [
        'driver_id',
        'bonus_rule_id',
        'error_message',
        'attempts',
        'last_error',
    ];
}


