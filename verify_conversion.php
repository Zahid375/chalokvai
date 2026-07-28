<?php
use App\Models\UserReferral;
use App\Models\User;
use Illuminate\Support\Facades\Session;

// 1. Create a referrer
$referrer = User::where('role', 'driver')->first() ?? User::factory()->create(['role' => 'driver']);

// 2. Create pending referral
$code = 'TEST' . rand(1000, 9999);
$referral = UserReferral::create([
    'user_id' => $referrer->id,
    'referral_code' => $code,
    'referral_phone' => '01900000000',
    'status' => 'pending'
]);

echo "Created referral: {$code} (ID: {$referral->id})\n";

// 3. Create a 'new' user who is logging in
$newUser = User::factory()->create(['role' => 'driver', 'phone' => '01900000000']);
echo "Created new user: {$newUser->id}\n";

// 4. Simulate Session
Session::put('referral_ref', $code);
echo "Session 'referral_ref' set to: " . Session::get('referral_ref') . "\n";

// 5. Execute Logic (mimicking OtpAuthController)
if (Session::has('referral_ref')) {
    $refCode = Session::get('referral_ref');
    $foundReferral = UserReferral::where('referral_code', $refCode)
        ->where('status', 'pending')
        ->first();

    if ($foundReferral) {
        $foundReferral->update([
            'status' => 'registered',
            'referred_user_id' => $newUser->id
        ]);
        echo "Referral updated to 'registered'\n";
    } else {
        echo "Referral match failed in logic block\n";
    }
    Session::forget('referral_ref');
}

// 6. Verify Result
$updated = UserReferral::find($referral->id);
if ($updated->status === 'registered' && $updated->referred_user_id == $newUser->id) {
    echo "SUCCESS: Referral tracked and linked correctly.\n";
} else {
    echo "FAILURE: Referral status: {$updated->status}, Linked User: {$updated->referred_user_id}\n";
}

// Cleanup
$newUser->delete();
$updated->delete();
