<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserReferral;

class DriverReferralController extends Controller
{
    public function index(Request $request)
    {
        // Calculate counts for driver referrals only
        $totalInvites = UserReferral::where('user_type', 'driver')->count();
        $totalRegistered = UserReferral::where('user_type', 'driver')
            ->whereNotNull('referred_user_id')
            ->count();
        $totalPending = UserReferral::where('user_type', 'driver')
            ->whereNull('referred_user_id')
            ->count();

        $query = UserReferral::with('referrer')
            ->where('user_type', 'driver')
            ->orderBy('created_at', 'desc');

        $referrals = $query->paginate(25);

        return view('admin.driver_referrals.index', compact('referrals', 'totalInvites', 'totalRegistered', 'totalPending'));
    }
}
