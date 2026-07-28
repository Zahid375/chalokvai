<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserReferral;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function store(Request $request, \App\Services\SmsService $smsService)
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:32'],
        ]);

        $user = Auth::user();

        // Generate unique referral code (Capital letters + Numbers)
        do {
            $referralCode = strtoupper(\Illuminate\Support\Str::random(8));
        } while (UserReferral::where('referral_code', $referralCode)->exists());

        $ref = UserReferral::create([
            'user_id' => $user ? $user->id : null,
            'user_type' => $user ? ($user->role ?? 'Driver') : 'Driver',
            'referral_phone' => $request->input('phone'),
            'referral_code' => $referralCode,
            'status' => 'pending',
            'complete_trip' => 0,
        ]);

        // Send SMS
        $message = \App\Models\SmsTemplate::getMessage('driver_invite', [
            'url' => route('driver.login', ['ref' => $referralCode]),
            'referral_code' => $referralCode,
            'driver_name' => $user->name ?? 'A Driver',
        ]);

        if ($message) {
            try {
                $smsService->sendSms($request->input('phone'), $message);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send referral SMS: ' . $e->getMessage());
            }
        }

        return response()->json(['success' => true, 'data' => $ref]);
    }

    /**
     * Show referrals for the authenticated driver.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // If this is an AJAX/DataTables request, return JSON suitable for DataTables server-side processing
        if ($request->ajax() || $request->wantsJson() || $request->has('draw')) {
            $baseQuery = UserReferral::query();
            if ($user) {
                $baseQuery->where('user_id', $user->id);
            }

            $recordsTotal = (clone $baseQuery)->count();

            // searching
            $search = $request->input('search.value');
            if ($search) {
                $baseQuery->where(function ($q) use ($search) {
                    $q->where('referral_phone', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            }

            $recordsFiltered = (clone $baseQuery)->count();

            // ordering
            $orderColIndex = intval($request->input('order.0.column', 4));
            $orderDir = $request->input('order.0.dir', 'desc');
            $colMap = [0 => 'id', 1 => 'referral_phone', 2 => 'status', 3 => 'complete_trip', 4 => 'created_at'];
            $orderBy = $colMap[$orderColIndex] ?? 'created_at';

            $start = intval($request->input('start', 0));
            $length = intval($request->input('length', 10));

            $rows = $baseQuery->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = $rows->map(function ($ref) {
                return [
                    'id' => $ref->id,
                    'referral_phone' => $ref->referral_phone,
                    'status' => ucfirst($ref->status),
                    'complete_trip' => $ref->complete_trip,
                    'created_at' => $ref->created_at ? $ref->created_at->diffForHumans() : '',
                ];
            })->toArray();

            return response()->json([
                'draw' => intval($request->input('draw', 0)),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        }

        // Fallback: non-AJAX request returns the view (legacy)
        $query = UserReferral::query();
        if ($user) {
            $query->where('user_id', $user->id);
        }

        $referrals = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('driver.referrals.index', compact('referrals'));
    }
}
