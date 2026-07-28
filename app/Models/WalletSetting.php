<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletSetting extends Model
{
    protected $table = 'wallet_settings';

    protected $fillable = [
        'max_settlement_days',
        'max_due_amount',
        'min_cash_withdrawal',
    ];

    /**
     * Return the single settings row (create defaults if missing)
     *
     * @return static
     */
    public static function current()
    {
        $first = static::first();
        if (!$first) {
            $first = static::create([
                'max_settlement_days' => 7,
                'max_due_amount' => 0,
                'min_cash_withdrawal' => 0,
            ]);
        }
        return $first;
    }
}
