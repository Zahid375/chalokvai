<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverLocationPreference;
use App\Models\DriverDocument;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\DriverReference;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Services\DriverOnboardingService;

class AuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER) {
                // Allow drivers to stay on this page to complete registration
                // or update their details, even if prompted before.
            } else {
                return redirect()->route('customer.dashboard');
            }
        }
        // If a social oauth payload exists in session (e.g. Google), merge it into onboard_prefill
        try {
            $social = session('social_oauth');
            if ($social && is_array($social)) {
                $prefill = session('onboard_prefill', []);
                if (!empty($social['name']) && empty($prefill['name']))
                    $prefill['name'] = $social['name'];
                if (!empty($social['email']) && empty($prefill['email']))
                    $prefill['email'] = $social['email'];
                // phone is typically collected via OTP flow, but if provider supplied it, prefer it
                if (!empty($social['phone']) && empty($prefill['phone']))
                    $prefill['phone'] = $social['phone'];
                session(['onboard_prefill' => $prefill]);
            }
        } catch (\Throwable $e) {
            // non-fatal
        }

        // If an authenticated driver (or a driver identifiable from the
        // onboarding prefill/session) reaches this page, ensure the form is
        // prefilled from any existing DB values and mark that we've prompted
        // them so the registration page is only shown once.
        try {
            $user = Auth::user();
            // If not logged in, attempt to find a driver by prefill phone/email
            if (!$user) {
                $prefill = session('onboard_prefill', []);
                if (!empty($prefill['phone'])) {
                    $user = User::query()->where('phone', preg_replace('/\D+/', '', $prefill['phone']))->where('role', User::ROLE_DRIVER)->first();
                }
                if (!$user && !empty($prefill['email'])) {
                    $user = User::query()->where('email', $prefill['email'])->where('role', User::ROLE_DRIVER)->first();
                }
            }

            if ($user && $user->isDriver()) {
                // ensure onboard_prefill has current user data so the form is prefilled
                try {
                    $prefill = session('onboard_prefill', []);
                    if (empty($prefill['name']) && !empty($user->name))
                        $prefill['name'] = $user->name;
                    if (empty($prefill['email']) && !empty($user->email))
                        $prefill['email'] = $user->email;
                    if (empty($prefill['phone']) && !empty($user->phone))
                        $prefill['phone'] = $user->phone;
                    // Merge existing driver profile fields into prefill so the registration
                    // form can show previously saved values on reloads as well.
                    try {
                        $profile = $user->driverProfile;
                        if ($profile) {
                            if (empty($prefill['nid_number']) && !empty($profile->nid_number))
                                $prefill['nid_number'] = $profile->nid_number;
                            if (empty($prefill['present_address']) && !empty($profile->present_address))
                                $prefill['present_address'] = $profile->present_address;
                            if (empty($prefill['permanent_address']) && !empty($profile->permanent_address))
                                $prefill['permanent_address'] = $profile->permanent_address;
                            if (empty($prefill['emergency_contact']) && !empty($profile->emergency_contact))
                                $prefill['emergency_contact'] = $profile->emergency_contact;
                            if (!empty($profile->date_of_birth)) {
                                try {
                                    $dt = Carbon::parse($profile->date_of_birth);
                                    if (empty($prefill['dob_day']))
                                        $prefill['dob_day'] = $dt->format('j');
                                    if (empty($prefill['dob_month']))
                                        $prefill['dob_month'] = $dt->format('n');
                                    if (empty($prefill['dob_year']))
                                        $prefill['dob_year'] = $dt->format('Y');
                                } catch (\Throwable $__d) {
                                }
                            }
                        }
                    } catch (\Throwable $__pf) {
                    }
                    session(['onboard_prefill' => $prefill]);
                } catch (\Throwable $__) {
                }

                // Mark that we've prompted them (only once)
                try {
                    if (empty($user->driver_registration_prompted_at)) {
                        $user->driver_registration_prompted_at = now();
                        $user->save();
                    }
                } catch (\Throwable $__p) {
                }
            }
        } catch (\Throwable $__) {
        }

        $defaultPassword = '12345678';
        return view('driver.register', compact('defaultPassword'));
    }

    public function register(Request $request, DriverOnboardingService $onboarding)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $currentYear = date('Y');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'password' => 'required|string|confirmed|min:6',
            // DOB components (all required)
            'dob_day' => 'required|integer|min:1|max:31',
            'dob_month' => 'required|integer|min:1|max:12',
            'dob_year' => 'required|integer|min:1860|max:' . $currentYear,
            // NID: either 10 or 17 digits (required)
            'nid_number' => ['required', 'regex:/^(?:\d{10}|\d{17})$/'],
            // Addresses (required)
            'present_address' => 'required|string|max:2000',
            'permanent_address' => 'required|string|max:2000',
            // Emergency contact (required)
            'emergency_contact' => 'required|regex:/^[0-9]{7,30}$/',
        ], [
            // Custom messages for required fields to match requested format
            'name.required' => 'Please enter full name',
            'dob_day.required' => 'Please enter date of birth',
            'dob_month.required' => 'Please enter date of birth',
            'dob_year.required' => 'Please enter date of birth',
            'phone.required' => 'Please enter phone number',
            'nid_number.required' => 'Please enter your 10 or 17 digit NID number',
            'present_address.required' => 'Please enter present address',
            'permanent_address.required' => 'Please enter permanent address',
            'emergency_contact.required' => 'Please enter emergency contact number',
            // format/regex messages
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).',
            'nid_number.regex' => 'NID must be exactly 10 or 17 digits.',
            'emergency_contact.regex' => 'Enter a valid emergency contact number (digits only).',
        ]);

        if (empty($data['email']) && empty($data['phone'])) {
            return back()->withErrors([
                'email' => 'Please provide either email or phone.',
                'phone' => 'Please provide either email or phone.'
            ])->withInput();
        }

        // If email is provided, ensure it's not used by someone else when creating a new user.
        if (!empty($data['email'])) {
            $exists = User::query()->where('email', $data['email'])->first();
            if ($exists && empty($data['phone'])) {
                // If no phone provided and email already exists, block create to avoid dupes.
                return back()->withErrors(['email' => 'Email already registered'])->withInput();
            }
        }

        // Prefer to find an existing driver by phone first, then by email. If found, update that
        // user record instead of creating a duplicate. When updating email, avoid overwriting
        // with an email that belongs to another account; in that case we silently skip updating
        // the email to avoid duplicate key errors.
        try {
            $existing = null;
            if (!empty($data['phone'])) {
                $existing = User::query()->where('phone', $data['phone'])->where('role', User::ROLE_DRIVER)->first();
            }
            if (!$existing && !empty($data['email'])) {
                $existing = User::query()->where('email', $data['email'])->where('role', User::ROLE_DRIVER)->first();
            }

            if ($existing) {
                $user = $existing;

                // Update name and password always
                $user->name = $data['name'];
                $user->password = Hash::make($data['password']);

                // Update email only if it's not already used by another user
                if (!empty($data['email'])) {
                    $conflict = User::query()->where('email', $data['email'])->where('id', '!=', $user->id)->first();
                    if (!$conflict) {
                        $user->email = $data['email'];
                    }
                }

                // Update phone if provided and not used by another user (or belongs to this user)
                if (!empty($data['phone'])) {
                    $phoneConflict = User::query()->where('phone', $data['phone'])->where('id', '!=', $user->id)->first();
                    if (!$phoneConflict) {
                        $user->phone = $data['phone'];
                    }
                }

                $user->save();

                // Ensure a driver profile exists
                if (!$user->driverProfile) {
                    $user->driverProfile()->create(['driver_status' => 'pending']);
                }
                // Persist additional profile fields from registration
                try {
                    $profileData = [];
                    if (!empty($data['dob_year']) && !empty($data['dob_month']) && !empty($data['dob_day'])) {
                        if (checkdate((int) $data['dob_month'], (int) $data['dob_day'], (int) $data['dob_year'])) {
                            $profileData['date_of_birth'] = sprintf('%04d-%02d-%02d', $data['dob_year'], $data['dob_month'], $data['dob_day']);
                        }
                    }
                    if (!empty($data['nid_number']))
                        $profileData['nid_number'] = $data['nid_number'];
                    if (!empty($data['present_address']))
                        $profileData['present_address'] = $data['present_address'];
                    if (!empty($data['permanent_address']))
                        $profileData['permanent_address'] = $data['permanent_address'];
                    if (!empty($data['emergency_contact']))
                        $profileData['emergency_contact'] = $data['emergency_contact'];

                    if (!empty($profileData)) {
                        $user->driverProfile()->update($profileData);
                    }
                } catch (\Throwable $__profile_e) {
                    // non-fatal: continue
                }
            } else {
                // Create new user if no existing driver matches by phone or email
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => User::ROLE_DRIVER,
                    'status' => 'inactive', // Drivers are inactive until approved
                ]);
                // Ensure a driver profile exists and is pending review
                $user->driverProfile()->create([
                    'driver_status' => 'pending'
                ]);
                // Persist additional profile fields from registration for new user
                try {
                    $profileData = [];
                    if (!empty($data['dob_year']) && !empty($data['dob_month']) && !empty($data['dob_day'])) {
                        if (checkdate((int) $data['dob_month'], (int) $data['dob_day'], (int) $data['dob_year'])) {
                            $profileData['date_of_birth'] = sprintf('%04d-%02d-%02d', $data['dob_year'], $data['dob_month'], $data['dob_day']);
                        }
                    }
                    if (!empty($data['nid_number']))
                        $profileData['nid_number'] = $data['nid_number'];
                    if (!empty($data['present_address']))
                        $profileData['present_address'] = $data['present_address'];
                    if (!empty($data['permanent_address']))
                        $profileData['permanent_address'] = $data['permanent_address'];
                    if (!empty($data['emergency_contact']))
                        $profileData['emergency_contact'] = $data['emergency_contact'];

                    if (!empty($profileData)) {
                        // update the just-created profile
                        $user->driverProfile()->update($profileData);
                    }
                } catch (\Throwable $__profile_e) {
                    // non-fatal: continue
                }
            }
        } catch (QueryException $e) {
            $errorCode = $e->errorInfo[1] ?? null;
            if ($errorCode == 1062) {
                // If we hit a duplicate key, try to recover by loading the existing user and proceeding.
                try {
                    $user = null;
                    if (!empty($data['phone']))
                        $user = User::query()->where('phone', $data['phone'])->first();
                    if (!$user && !empty($data['email']))
                        $user = User::query()->where('email', $data['email'])->first();
                    if (!$user) {
                        return back()->withErrors(['email' => 'A user with the provided credentials already exists'])->withInput();
                    }
                } catch (\Throwable $__) {
                    return back()->withErrors(['email' => 'A user with the provided credentials already exists'])->withInput();
                }
            }
            throw $e;
        }

        // Log the user in so they can continue onboarding (upload documents).
        // Keep their account inactive for booking purposes but allow profile completion.
        Auth::login($user, true);
        session()->flash('clear_local_storage', true);

        // Note: do NOT set driver_registration_prompted_at here. That timestamp is
        // recorded when the user actually visits the registration page (showRegister),
        // not at the moment of form submission. This avoids marking users as prompted
        // prematurely.
        // Clear any onboarding prefill data from session
        try {
            session()->forget('onboard_prefill');
        } catch (\Throwable $__) {
        }

        // After saving step 1, decide whether to skip ahead based on remaining required data
        $status = $onboarding->buildStatus($user);
        $sections = $status['sections'] ?? [];

        if (isset($sections['driving_info'])) {
            // Still missing driving info, go to Page 2
            return redirect()->route('driver.register.driving');
        }

        if (isset($sections['documents'])) {
            // Driving info complete but documents missing, jump straight to documents step
            return redirect()->route('driver.post-register-docs');
        }

        // All onboarding steps complete – go straight to dashboard
        return redirect()->route('driver.dashboard');
    }

    /**
     * Show driving information form (post-registration step)
     */
    public function showDrivingInfo()
    {
        $driver = Auth::user();
        if (!$driver || !$driver->isDriver()) {
            return redirect()->route('driver.login');
        }

        $profile = $driver->driverProfile;
        $references = DriverReference::query()->where('driver_id', $driver->id)->orderBy('reference_number')->get();

        // Preload driving locations: all states belonging to Bangladesh (country_id = 18)
        $drivingStates = DB::table('states')
            ->where('country_id', 18)
            ->orderBy('name')
            ->select('id', 'name')
            ->get();

        $selectedDrivingStateId = null;
        if ($profile && $profile->preferred_city) {
            $match = $drivingStates->firstWhere('name', $profile->preferred_city);
            if ($match) {
                $selectedDrivingStateId = $match->id;
            }
        }

        // Default to Dhaka if nothing stored yet
        if (!$selectedDrivingStateId) {
            $match = $drivingStates->firstWhere('name', 'Dhaka District')
                ?? $drivingStates->firstWhere('name', 'Dhaka Division');
            if ($match) {
                $selectedDrivingStateId = $match->id;
            }
        }

        return view('driver.driving_info', [
            'driver' => $driver,
            'profile' => $profile,
            'references' => $references,
            'drivingStates' => $drivingStates,
            'selectedDrivingStateId' => $selectedDrivingStateId,
        ]);
    }

    /**
     * Handle driving information form submission.
     */
    public function postDrivingInfo(Request $request, DriverOnboardingService $onboarding)
    {
        $driver = Auth::user();
        if (!$driver || !$driver->isDriver()) {
            return redirect()->route('driver.login');
        }

        $currentYear = date('Y');
        $data = $request->validate([
            'driving_license_number' => 'required|string',
            'dl_day' => 'required|integer|min:1|max:31',
            'dl_month' => 'required|integer|min:1|max:12',
            'dl_year' => 'required|integer|min:' . ($currentYear - 100) . '|max:' . ($currentYear + 50),
            'driving_state_id' => 'required|integer|exists:states,id',
            'reference1_name' => 'required|string|max:255',
            'reference1_relation' => 'required|string|max:255',
            'reference1_contact' => 'required|regex:/^[0-9]{7,30}$/',
            'reference2_name' => 'nullable|string|max:255',
            'reference2_relation' => 'nullable|string|max:255',
            'reference2_contact' => 'nullable|regex:/^[0-9]{7,30}$/',
        ], [
            // Required field messages
            'driving_license_number.required' => 'Please enter your driving license number',
            'dl_day.required' => 'Please enter driving license expiry date',
            'dl_month.required' => 'Please enter driving license expiry date',
            'dl_year.required' => 'Please enter driving license expiry date',
            'reference1_name.required' => 'Please enter reference name',
            'reference1_relation.required' => 'Please enter reference relation',
            'reference1_contact.required' => 'Please enter reference contact number',
            'driving_state_id.required' => 'Please select a driving location',
            'reference2_name.required' => 'Please enter reference name',
            'reference2_relation.required' => 'Please enter reference relation',
            'reference2_contact.required' => 'Please enter reference contact number',

            // Format / other messages
            'reference1_contact.regex' => 'Enter a valid contact number for reference',
            'reference2_contact.regex' => 'Enter a valid contact number for reference',
        ]);

        // compute expiry date
        $expiry = null;
        if (!empty($data['dl_year']) && !empty($data['dl_month']) && !empty($data['dl_day'])) {
            if (checkdate((int) $data['dl_month'], (int) $data['dl_day'], (int) $data['dl_year'])) {
                $expiry = sprintf('%04d-%02d-%02d', $data['dl_year'], $data['dl_month'], $data['dl_day']);
            } else {
                return back()->withErrors(['dl_day' => 'Enter a valid expiry date'])->withInput();
            }
        }

        // Save into driver profile and location preferences
        try {
            // Resolve state name for storing in preferred_city / preferences
            $stateName = null;
            try {
                $stateName = DB::table('states')
                    ->where('id', $data['driving_state_id'])
                    ->value('name');
            } catch (\Throwable $__) {
            }

            $profileData = [
                'drivers_license' => $data['driving_license_number'],
            ];
            if ($expiry) {
                $profileData['drivers_license_expiry'] = $expiry;
            }
            if ($stateName) {
                $profileData['preferred_city'] = $stateName;
            }

            $driver->driverProfile()->update($profileData);

            // Persist driving location preference
            if ($stateName) {
                DriverLocationPreference::updateOrCreate(
                    ['driver_id' => $driver->id],
                    [
                        'from_location' => $stateName,
                        'to_location' => null,
                        'priority' => 'High',
                    ]
                );
            }
        } catch (\Throwable $__e) {
            // continue
        }

        // Save references (1 and optional 2)
        try {
            // Reference 1
            $ref1 = DriverReference::firstOrNew(['driver_id' => $driver->id, 'reference_number' => 1]);
            $ref1->name = $data['reference1_name'];
            $ref1->relation = $data['reference1_relation'];
            $ref1->contact_number = $data['reference1_contact'];
            $ref1->status = $ref1->status ?? 'pending';
            $ref1->save();

            // Reference 2 (optional)
            if (!empty($data['reference2_name']) || !empty($data['reference2_relation']) || !empty($data['reference2_contact'])) {
                $ref2 = DriverReference::firstOrNew(['driver_id' => $driver->id, 'reference_number' => 2]);
                $ref2->name = $data['reference2_name'] ?? null;
                $ref2->relation = $data['reference2_relation'] ?? null;
                $ref2->contact_number = $data['reference2_contact'] ?? null;
                $ref2->status = $ref2->status ?? 'pending';
                $ref2->save();
            }
        } catch (\Throwable $__r) {
            // continue
        }

        // After saving step 2, decide whether documents step is still required
        $status = $onboarding->buildStatus($driver);
        $sections = $status['sections'] ?? [];

        if (isset($sections['documents'])) {
            // Documents (or profile picture) still missing – continue to upload step
            return redirect()->route('driver.post-register-docs');
        }

        // Documents already complete – skip to dashboard
        return redirect()->route('driver.dashboard');
    }

    /**
     * Show dedicated post-registration documents upload page.
     * This route requires the driver to be authenticated.
     */
    public function showPostRegisterDocuments()
    {
        $driver = Auth::user();
        if (!$driver || !$driver->isDriver()) {
            return redirect()->route('driver.login');
        }

        // Preload latest driver documents (license, nid, address) and compute friendly statuses
        $docModel = DriverDocument::class;
        $types = [
            'drivers_license' => 'license',
            'drivers_nid' => 'nid',
            'drivers_proof_of_address' => 'address',
        ];
        $statuses = [];
        $documentStatusRaw = [];
        foreach ($types as $frontend => $adminType) {
            $doc = $docModel::query()->where('driver_id', $driver->id)->where('type', $adminType)->latest()->first();
            if (!$doc) {
                $statuses[$frontend] = 'Not uploaded';
                $documentStatusRaw[$frontend] = null;
            } else {
                $documentStatusRaw[$frontend] = $doc->status;
                switch ($doc->status) {
                    case 'verified':
                        $statuses[$frontend] = 'Verified';
                        break;
                    case 'rejected':
                        $statuses[$frontend] = 'Rejected';
                        break;
                    default:
                        // treat any non-verified/non-rejected status as pending review
                        $statuses[$frontend] = 'In Review';
                        break;
                }
            }
        }

        // Provide profile picture URL if set on driver profile so preview persists across reloads
        $profilePictureUrl = null;
        try {
            $profile = $driver->driverProfile;
            if ($profile && !empty($profile->profile_picture)) {
                if (Storage::disk('public')->exists($profile->profile_picture)) {
                    // Generate a public URL using the storage helper
                    $profilePictureUrl = Storage::url($profile->profile_picture);
                } else {
                    // still expose path as-is (in case storage is remote or file was moved)
                    $profilePictureUrl = $profile->profile_picture;
                }
            }
        } catch (\Throwable $__e) {
            // non-fatal
        }

        return view('driver.post_register_documents', compact('driver', 'statuses', 'documentStatusRaw', 'profilePictureUrl'));
    }

    /**
     * Skip post-registration documents step. Marks the prompted timestamp so it will not show again.
     */
    public function skipPostRegisterDocuments()
    {
        $driver = Auth::user();
        if (!$driver || !$driver->isDriver()) {
            return response()->json(['success' => false, 'message' => 'Not authorized'], 403);
        }

        try {
            if (empty($driver->driver_registration_prompted_at)) {
                $driver->driver_registration_prompted_at = now();
                $driver->save();
            }
            // clear onboarding prefill from session
            try {
                session()->forget('onboard_prefill');
            } catch (\Throwable $__) {
            }
            return response()->json(['success' => true, 'redirect' => route('driver.dashboard')]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Failed to skip'], 500);
        }
    }

    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER)
                return redirect()->route('driver.dashboard');
            return redirect()->route('customer.dashboard');
        }
        return view('driver.login');
    }

    public function login(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }
        $data = $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|regex:/^[0-9]{10,15}$/',
            'password' => 'required|string',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).'
        ]);

        // Require at least one identifier: email or phone
        if (empty($data['email']) && empty($data['phone'])) {
            return back()->withErrors([
                'email' => 'Please provide either email or mobile number.',
                'phone' => 'Please provide either email or mobile number.'
            ])->withInput();
        }

        $credentials = [];
        if (!empty($data['email']))
            $credentials['email'] = $data['email'];
        if (!empty($data['phone']))
            $credentials['phone'] = $data['phone'];
        $credentials['password'] = $data['password'];

        if (Auth::attempt($credentials)) {
            return redirect()->route('driver.dashboard');
        }

        // Attach invalid credentials to password field for inline display
        return back()->withErrors(['password' => 'Invalid credentials'])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
