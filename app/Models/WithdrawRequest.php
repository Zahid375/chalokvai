<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawRequest extends Model
{
    protected $fillable = ['driver_id','amount','currency','status','notes','meta'];

    protected $casts = [
        'meta' => 'array',
        'amount' => 'decimal:2',
    ];
}
