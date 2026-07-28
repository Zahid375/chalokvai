<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\WithdrawRequest;
use App\Services\WalletService;

class WithdrawRequestController extends Controller
{
    // Driver creates a withdraw request
    public function store(Request $request)
    {
        $driver = Auth::user();
        $data = $request->validate([
            'amount' => 'required|numeric',
        ]);

        // Load wallet to check available funds
        $wallet = DB::table('driver_wallets')->where('driver_id', $driver->id)->first();
        $available = floatval(($wallet->balance ?? 0) - ($wallet->reserved_balance ?? 0));

        // Load minimum withdrawal amount
        try {
            $minWithdraw = (float) DB::table('wallet_settings')->value('min_cash_withdrawal');
        } catch (\Throwable $_) {
            $minWithdraw = 0.0;
        }

        $amount = floatval($data['amount']);

        if ($amount <= 0) {
            return redirect()->back()->withErrors(['amount' => 'Amount must be greater than zero']);
        }

        if ($amount < $minWithdraw) {
            return redirect()->back()->withErrors(['amount' => "Minimum withdraw amount is ৳{$minWithdraw}"]);
        }

        if ($amount > $available) {
            return redirect()->back()->withErrors(['amount' => 'Insufficient available balance']);
        }

        $wr = WithdrawRequest::create([
            'driver_id' => $driver->id,
            'amount' => $amount,
            'currency' => 'BDT',
            'status' => 'pending',
        ]);

        return redirect()->back()->with('status', 'Withdraw request submitted');
    }

    // Show driver withdraw request form
    public function create()
    {
        $driver = Auth::user();
        // load wallet info if needed
        $wallet = DB::table('driver_wallets')->where('driver_id', $driver->id)->first();
        $available = ($wallet->balance ?? 0) - ($wallet->reserved_balance ?? 0);
        try {
            $minWithdraw = (float) DB::table('wallet_settings')->value('min_cash_withdrawal');
        } catch (\Throwable $_) {
            $minWithdraw = 0.0;
        }
        return view('driver.withdraws.create', compact('available', 'minWithdraw'));
    }

    // Admin lists and updates
    public function indexAdmin()
    {
        $requests = WithdrawRequest::orderByDesc('created_at')->paginate(50);
        return view('admin.withdraws.index', compact('requests'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $action = $request->get('action'); // approve, reject, paid
        $wr = WithdrawRequest::findOrFail($id);
        if ($action === 'approve') {
            // Reserve funds for this withdraw so they are not available for other payouts
            $walletService = app(WalletService::class);
            try {
                $walletService->reserveFunds($wr->driver_id, $wr->amount, 'withdraw_reserve_' . $wr->id, ['withdraw_request_id' => $wr->id]);
                $wr->update(['status' => 'approved']);
            } catch (\Throwable $e) {
                return redirect()->back()->with('status', 'Failed to reserve funds: ' . $e->getMessage());
            }
        }
        if ($action === 'reject') {
            $wr->update(['status' => 'rejected']);
        }
        if ($action === 'paid') {
            $walletService = app(WalletService::class);
            $idempotencyKey = 'withdraw_paid_' . $wr->id;
            try {
                $walletService->finalizeWithdraw($wr->driver_id, $wr->amount, $idempotencyKey, ['withdraw_request_id' => $wr->id]);
                $wr->update(['status' => 'paid']);
            } catch (\Throwable $e) {
                return redirect()->back()->with('status', 'Failed to finalize withdrawal: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('status', 'Withdraw request updated');
    }
}
