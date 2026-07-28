<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BonusCreditFailure;
use App\Jobs\CreditDriverBonusJob;

class BonusMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $limit = (int) $request->get('limit', 50);
        $rows = BonusCreditFailure::orderByDesc('created_at')->limit($limit)->get();
        return view('admin.bonus_credit_failures', compact('rows'));
    }
    public function markResolved(Request $request, $id)
    {
        $row = BonusCreditFailure::find($id);
        if ($row) {
            $row->delete();
            return redirect()->route('admin.bonus-credit-failures.index')->with('success', 'Marked resolved.');
        }
        return redirect()->route('admin.bonus-credit-failures.index')->with('error', 'Not found.');
    }

    public function retry(Request $request, $id)
    {
        $row = BonusCreditFailure::find($id);
        if (! $row) {
            return redirect()->route('admin.bonus-credit-failures.index')->with('error', 'Not found.');
        }

        try {
            // Dispatch credit job (idempotent)
            CreditDriverBonusJob::dispatch($row->driver_id, $row->bonus_rule_id, 0);
            // Optionally delete the failure record to avoid duplicates
            $row->delete();
            return redirect()->route('admin.bonus-credit-failures.index')->with('success', 'Retry dispatched.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.bonus-credit-failures.index')->with('error', 'Retry failed: ' . $e->getMessage());
        }
    }
}


