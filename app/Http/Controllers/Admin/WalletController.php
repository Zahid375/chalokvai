<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\WalletService;
use Illuminate\Support\Facades\Auth;
use App\Jobs\RunReconcileCommand;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $drivers = DB::table('users')->where('role', 'driver');
        if ($q) {
            $drivers = $drivers->where(function($r) use ($q) {
                $r->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            });
        }
        $drivers = $drivers->select('id','name','phone')->paginate(25);

        // Fetch wallet balances in batch
        $driverIds = $drivers->pluck('id')->toArray();
        $wallets = DB::table('driver_wallets')->whereIn('driver_id', $driverIds)->get()->keyBy('driver_id');

        return view('admin.wallets.index', compact('drivers','wallets','q'));
    }

    public function show($id)
    {
        // DB query builder doesn't provide firstOrFail(), use first() and handle missing record
        $driver = DB::table('users')->where('id', $id)->first();
        if (! $driver) {
            abort(404, 'Driver not found');
        }

        $wallet = DB::table('driver_wallets')->where('driver_id', $id)->first();
        $transactions = DB::table('driver_wallet_transactions')->where('driver_id', $id)->orderByDesc('created_at')->paginate(50);

        // Decode meta (if stored as JSON string) for safe display in the view
        $transactions->getCollection()->transform(function ($tx) {
            if (isset($tx->meta) && is_string($tx->meta)) {
                $decoded = json_decode($tx->meta, true);
                $tx->meta = $decoded === null ? $tx->meta : $decoded;
            }
            return $tx;
        });

        return view('admin.wallets.show', compact('driver','wallet','transactions'));
    }

    /**
     * Dispatch a job to run full reconcile for all drivers (queued) to avoid long-running request.
     */
    public function reconcileAll()
    {
        // authorize - only admins
        $currentUser = Auth::user();
        if (! ($currentUser && method_exists($currentUser, 'isAdmin') && $currentUser->isAdmin())) {
            abort(403, 'This action is unauthorized.');
        }

        // Dispatch job
        RunReconcileCommand::dispatch();

        return redirect()->back()->with('status', 'Reconcile job dispatched. Check logs for progress.');
    }

    public function reconcile(Request $request, WalletService $walletService, $id)
    {
        // Compute ledger balance
        $ledgerSum = DB::table('driver_wallet_transactions')->where('driver_id', $id)
            ->selectRaw("COALESCE(SUM(CASE WHEN direction='credit' THEN amount WHEN direction='debit' THEN -amount ELSE 0 END),0) as calc_balance")
            ->value('calc_balance');
        $ledgerBalance = round(floatval($ledgerSum ?? 0), 2);

        // Get current materialized wallet balance
    $wallet = DB::table('driver_wallets')->where('driver_id', $id)->first();
    // avoid accessing property on null; use null-safe access if available or fallback
    $walletBalance = $wallet?->balance ?? 0;

    $diff = round($ledgerBalance - $walletBalance, 2);
        if ($diff === 0) {
            return redirect()->back()->with('status', 'Wallet already in sync');
        }

        // Use WalletService to create an adjustment transaction so ledger remains source of truth
    $idempotencyKey = 'reconcile_adjustment_driver_' . $id . '_' . now()->timestamp;
        if ($diff > 0) {
            // credit driver
            $walletService->applyTransaction($id, $diff, 'credit', 'reconcile_adjustment', null, $idempotencyKey, ['reason' => 'reconcile']);
        } else {
            // debit driver
            $walletService->applyTransaction($id, abs($diff), 'debit', 'reconcile_adjustment', null, $idempotencyKey, ['reason' => 'reconcile']);
        }

        return redirect()->back()->with('status', 'Reconciled driver wallet via adjustment transaction');
    }
}
