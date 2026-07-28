<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletSetting;
use Illuminate\Http\Request;

class WalletSettingsController extends Controller
{
    public function edit()
    {
        $settings = WalletSetting::current();
        return view('admin.wallet-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'max_settlement_days' => 'required|integer|min:0|max:365',
            'max_due_amount' => 'required|numeric|min:0',
            'min_cash_withdrawal' => 'required|numeric|min:0',
        ]);

        $settings = WalletSetting::current();
        $settings->update($data);

        return back()->with('success', 'Wallet settings updated.');
    }
}
