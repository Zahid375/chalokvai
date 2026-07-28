<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SmsController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function index()
    {
        $customers = User::where('role', 'customer')->latest()->get();
        $drivers = User::where('role', 'driver')->latest()->get();

        return view('admin.sms.index', compact('customers', 'drivers'));
    }

    public function sendSingle(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'message' => 'required|string|max:500',
        ]);

        $lockKey = 'sms_lock_' . $request->phone . '_' . md5($request->message);
        if (Cache::has($lockKey)) {
            return response()->json(['success' => false, 'message' => 'Duplicate request detected. Please wait.'], 429);
        }
        Cache::put($lockKey, true, 5); // 5 second lock

        try {
            Log::info('SmsController: Sending individual SMS', ['phone' => $request->phone, 'message' => $request->message]);
            // Reverting to 'T' as 'P' is failing delivery. Duplicate fixes should handle the 'double' issue.
            $this->smsService->sendSms($request->phone, $request->message, 'T');
            return response()->json(['success' => true, 'message' => 'SMS sent successfully.']);
        } catch (\Exception $e) {
            Cache::forget($lockKey);
            Log::error('SMS Send Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function sendBulk(Request $request)
    {
        $request->validate([
            'role' => 'required|in:customer,driver',
            'message' => 'required|string|max:500',
        ]);

        $users = User::where('role', $request->role)->whereNotNull('phone')->get();
        $successCount = 0;
        $failCount = 0;

        foreach ($users as $user) {
            try {
                $bulkLockKey = 'sms_bulk_lock_' . $user->phone . '_' . md5($request->message);
                if (Cache::has($bulkLockKey))
                    continue;
                Cache::put($bulkLockKey, true, 10);

                Log::info('SmsController: Sending bulk SMS', ['phone' => $user->phone]);
                $this->smsService->sendSms($user->phone, $request->message, 'T');
                $successCount++;
            } catch (\Exception $e) {
                Log::error("Bulk SMS failed for {$user->phone}: " . $e->getMessage());
                $failCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Bulk SMS process completed. Success: $successCount, Failed: $failCount"
        ]);
    }
}
