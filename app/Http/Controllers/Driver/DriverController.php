<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverProfile;
use App\Models\DriverDocument;
use App\Models\DriverReference;
use App\Models\DriverLocationPreference;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Fetch all drivers for client-side DataTables
            $drivers = User::where('role', 'driver')
                ->with('driverProfile')
                ->latest()
                ->get();

            return view('admin.driver.index', compact('drivers'));
        } catch (\Exception $e) {
            Log::error('Error fetching drivers: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to fetch drivers.');
        }
    }

    public function create()
    {
        // Preload driving states for the driving info step (Bangladesh country id = 18)
        $drivingStates = [];
        try {
            $drivingStates = DB::table('states')
                ->where('country_id', 18)
                ->orderBy('name')
                ->select('id', 'name')
                ->get();
        } catch (\Throwable $__) {
            $drivingStates = collect([]);
        }

        return view('admin.driver.create', compact('drivingStates'));
    }

    public function store(Request $request)
    {
        // Normalize phone to digits if provided
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', $request->input('phone'))]);
        }

        // Support step-based submission for admin create: step=personal creates minimal driver and returns JSON
        $step = $request->input('step', 'full');
        if ($step === 'personal') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email',
                'phone' => 'required|regex:/^[0-9]{10,15}$/',
                'date_of_birth' => 'required|date|before:today',
                'nid_number' => ['required', 'regex:/^(?:\\d{10}|\\d{17})$/'],
                'present_address' => 'required|string|max:2000',
                'permanent_address' => 'required|string|max:2000',
                'emergency_contact' => 'required|regex:/^[0-9]{7,30}$/',
            ], [
                'phone.regex' => 'Enter a valid mobile number (10-15 digits).',
                'nid_number.regex' => 'NID must be exactly 10 or 17 digits.',
            ]);

            DB::beginTransaction();
            try {
                $driver = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => null,
                    'role' => 'driver',
                    'status' => 'inactive',
                ]);

                $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id], ['driver_status' => 'inactive', 'online_status' => false]);

                $profileData = [];
                if ($request->filled('date_of_birth')) {
                    try {
                        $profileData['date_of_birth'] = Carbon::parse($request->input('date_of_birth'))->format('Y-m-d');
                    } catch (\Throwable $__) {
                    }
                }
                if ($request->filled('nid_number'))
                    $profileData['nid_number'] = $request->input('nid_number');
                if ($request->filled('present_address'))
                    $profileData['present_address'] = $request->input('present_address');
                if ($request->filled('permanent_address'))
                    $profileData['permanent_address'] = $request->input('permanent_address');
                if ($request->filled('emergency_contact'))
                    $profileData['emergency_contact'] = $request->input('emergency_contact');
                if (!empty($profileData)) {
                    $profile->fill($profileData)->save();
                }

                DB::commit();
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => true, 'driver_id' => $driver->id]);
                }
                return redirect()->route('admin.drivers.create.driving', ['driver' => $driver->id])->with('success', 'Driver created successfully. Continue to driving info.');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error creating driver (step personal): ' . $e->getMessage());
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Failed to create driver'], 500);
                }
                return redirect()->back()->withInput()->with('error', 'Failed to create driver.');
            }
        }

        $request->validate([
            // Step 1 - personal
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'nullable|regex:/^[0-9]{10,15}$/',
            // password is not required when admin creates driver
            'date_of_birth' => 'nullable|date|before:today',
            'nid_number' => ['nullable', 'regex:/^(?:\\d{10}|\\d{17})$/'],
            'present_address' => 'nullable|string|max:2000',
            'permanent_address' => 'nullable|string|max:2000',
            'emergency_contact' => 'nullable|regex:/^[0-9]{7,30}$/',

            // Step 2 - driving
            'drivers_license' => 'nullable|string|max:255',
            'drivers_license_expiry' => 'nullable|date|after:today',
            'driving_state_id' => 'nullable|integer|exists:states,id',
            'reference1_name' => 'required_with:reference1_contact|string|max:255',
            'reference1_relation' => 'required_with:reference1_contact|string|max:255',
            'reference1_contact' => 'required_with:reference1_name|regex:/^[0-9]{7,30}$/',
            'reference2_name' => 'nullable|string|max:255',
            'reference2_relation' => 'nullable|string|max:255',
            'reference2_contact' => 'nullable|regex:/^[0-9]{7,30}$/',

            // Step 3 - documents (admin-uploaded)
            'license_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'nid_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'address_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ], [
            'phone.regex' => 'Enter a valid mobile number (10-15 digits).',
            'nid_number.regex' => 'NID must be exactly 10 or 17 digits.',
            'emergency_contact.regex' => 'Enter a valid emergency contact number (digits only).',
            'drivers_license_expiry.after' => 'Driving licence expiry must be a future date.',
            'reference1_contact.regex' => 'Enter a valid contact number for reference 1.',
            'reference2_contact.regex' => 'Enter a valid contact number for reference 2.',
        ]);

        DB::beginTransaction();

        try {
            $driver = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                // Hash password explicitly when provided
                'password' => $request->filled('password') ? \Illuminate\Support\Facades\Hash::make($request->password) : null,
                'role' => 'driver',
                'status' => 'active',
            ]);

            // Ensure a driver profile exists and is marked active when created by admin
            $profile = DriverProfile::firstOrCreate(
                ['user_id' => $driver->id],
                [
                    'driver_status' => 'active',
                    'online_status' => false,
                ]
            );

            // Persist personal info (step 1)
            try {
                $profileData = [];
                if ($request->filled('date_of_birth')) {
                    try {
                        $profileData['date_of_birth'] = Carbon::parse($request->input('date_of_birth'))->format('Y-m-d');
                    } catch (\Throwable $__) {
                    }
                }
                if ($request->filled('nid_number'))
                    $profileData['nid_number'] = $request->input('nid_number');
                if ($request->filled('present_address'))
                    $profileData['present_address'] = $request->input('present_address');
                if ($request->filled('permanent_address'))
                    $profileData['permanent_address'] = $request->input('permanent_address');
                if ($request->filled('emergency_contact'))
                    $profileData['emergency_contact'] = $request->input('emergency_contact');
                if (!empty($profileData)) {
                    $profile->fill($profileData)->save();
                }
            } catch (\Throwable $__) {
            }

            // Persist driving info (step 2)
            try {
                $profileData = [];
                if ($request->filled('drivers_license'))
                    $profileData['drivers_license'] = $request->input('drivers_license');
                if ($request->filled('drivers_license_expiry')) {
                    try {
                        $profileData['drivers_license_expiry'] = Carbon::parse($request->input('drivers_license_expiry'))->format('Y-m-d');
                    } catch (\Throwable $__) {
                    }
                }
                if (!empty($profileData)) {
                    $profile->fill($profileData)->save();
                }

                // Driving state -> preferred_city + driver location preference
                if ($request->filled('driving_state_id')) {
                    try {
                        $stateName = DB::table('states')->where('id', $request->input('driving_state_id'))->value('name');
                        if ($stateName) {
                            $profile->preferred_city = $stateName;
                            $profile->save();
                            DriverLocationPreference::updateOrCreate(
                                ['driver_id' => $driver->id],
                                [
                                    'from_location' => $stateName,
                                    'to_location' => null,
                                    'priority' => 'High',
                                ]
                            );
                        }
                    } catch (\Throwable $__) {
                    }
                }
            } catch (\Throwable $__) {
            }

            // Persist references
            try {
                if ($request->filled('reference1_name') || $request->filled('reference1_relation') || $request->filled('reference1_contact')) {
                    $ref1 = DriverReference::firstOrNew(['driver_id' => $driver->id, 'reference_number' => 1]);
                    $ref1->name = $request->input('reference1_name') ?? $ref1->name;
                    $ref1->relation = $request->input('reference1_relation') ?? $ref1->relation;
                    $ref1->contact_number = $request->input('reference1_contact') ?? $ref1->contact_number;
                    $ref1->status = $ref1->status ?? 'pending';
                    $ref1->save();
                }
                if ($request->filled('reference2_name') || $request->filled('reference2_relation') || $request->filled('reference2_contact')) {
                    $ref2 = DriverReference::firstOrNew(['driver_id' => $driver->id, 'reference_number' => 2]);
                    $ref2->name = $request->input('reference2_name') ?? $ref2->name;
                    $ref2->relation = $request->input('reference2_relation') ?? $ref2->relation;
                    $ref2->contact_number = $request->input('reference2_contact') ?? $ref2->contact_number;
                    $ref2->status = $ref2->status ?? 'pending';
                    $ref2->save();
                }
            } catch (\Throwable $__) {
            }

            // Persist documents uploaded by admin (step 3) and mark approved
            try {
                // Profile picture
                if ($request->hasFile('profile_picture')) {
                    $file = $request->file('profile_picture');
                    $filename = time() . '_profile.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('driver-profiles', $driver->id . '/' . $filename, 'public');
                    $profile->profile_picture = $path;
                    $profile->save();

                    // Sync to User avatar for global consistency
                    $driver->avatar = $path;
                    $driver->save();
                }

                // License file
                if ($request->hasFile('license_file')) {
                    $file = $request->file('license_file');
                    $path = $file->storeAs('driver-documents', $driver->id . '/license_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                    DriverDocument::create([
                        'driver_id' => $driver->id,
                        'type' => 'license',
                        'file_path' => $path,
                        'status' => 'approved',
                    ]);
                }

                // NID file
                if ($request->hasFile('nid_file')) {
                    $file = $request->file('nid_file');
                    $path = $file->storeAs('driver-documents', $driver->id . '/nid_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                    DriverDocument::create([
                        'driver_id' => $driver->id,
                        'type' => 'nid',
                        'file_path' => $path,
                        'status' => 'approved',
                    ]);
                }

                // Address proof
                if ($request->hasFile('address_file')) {
                    $file = $request->file('address_file');
                    $path = $file->storeAs('driver-documents', $driver->id . '/address_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                    DriverDocument::create([
                        'driver_id' => $driver->id,
                        'type' => 'address',
                        'file_path' => $path,
                        'status' => 'approved',
                    ]);
                }
            } catch (\Throwable $__) {
            }

            DB::commit();

            return redirect()->route('admin.drivers.index')
                ->with('success', 'Driver created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating driver: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to create driver.');
        }
    }

    public function edit($id)
    {
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            return view('admin.driver.edit', compact('driver'));
        } catch (\Exception $e) {
            Log::error('Error fetching driver for edit: ' . $e->getMessage());
            return redirect()->route('admin.drivers.index')
                ->with('error', 'Driver not found.');
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $driver = User::where('role', 'driver')->findOrFail($id);


            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'email' => 'nullable|email|unique:users,email,' . $driver->id,
            ]);

            $updateData = $request->only('name', 'phone');
            if ($request->filled('email')) {
                $updateData['email'] = $request->input('email');
            }
            $driver->update($updateData);

            DB::commit();

            $tab = $request->input('tab', 'profile');
            return redirect()->route('admin.drivers.show', ['id' => $driver->id, 'tab' => $tab])
                ->with('success', 'Driver updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating driver: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update driver.');
        }
    }

    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $driver = User::where('role', 'driver')->findOrFail($id);

            // Validate password confirmation (admin's current password)
            $request->validate([
                'password' => 'required|string',
            ]);

            if (!Auth::check() || !Hash::check($request->input('password'), Auth::user()->password)) {
                return redirect()->back()->with('error', 'Password is incorrect.');
            }

            $driver->delete();

            DB::commit();

            return redirect()->route('admin.drivers.index')
                ->with('success', 'Driver deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting driver: ' . $e->getMessage());
            return redirect()->route('admin.drivers.index')
                ->with('error', 'Failed to delete driver.');
        }
    }

    public function toggleStatus($id)
    {
        DB::beginTransaction();

        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);

            $targetStatus = ($driver->status === 'active') ? 'inactive' : 'active';

            // If activating, ensure all three required documents are uploaded AND approved (license, nid, address)
            if ($targetStatus === 'active') {
                $hasLicense = DriverDocument::where('driver_id', $driver->id)->where('type', 'license')->where('status', 'approved')->exists();
                $hasNid = DriverDocument::where('driver_id', $driver->id)->where('type', 'nid')->where('status', 'approved')->exists();
                $hasAddress = DriverDocument::where('driver_id', $driver->id)->where('type', 'address')->where('status', 'approved')->exists();
                if (!($hasLicense && $hasNid && $hasAddress)) {
                    DB::rollBack();
                    return redirect()->route('admin.drivers.index')
                        ->with('error', 'Upload all documents and get them approved (License, NID, Address) before activating the driver.');
                }
            }

            // Update both User.status and DriverProfile.driver_status
            $driver->status = $targetStatus;
            $driver->save();

            $profile->driver_status = $targetStatus;
            if ($targetStatus === 'inactive') {
                // Optionally force offline when inactivating
                $profile->online_status = false;
            }
            $profile->save();

            DB::commit();

            return redirect()->route('admin.drivers.index')
                ->with('success', 'Driver status updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error toggling driver status: ' . $e->getMessage());
            return redirect()->route('admin.drivers.index')
                ->with('error', 'Failed to update driver status.');
        }
    }

    public function show($id)
    {
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
            $documents = DriverDocument::where('driver_id', $driver->id)->latest()->get();
            $docMap = [
                'license' => $documents->where('type', 'license')->first(),
                'nid' => $documents->where('type', 'nid')->first(),
                'address' => $documents->where('type', 'address')->first(),
            ];
            // Driver bookings (assigned to this driver)
            $bookings = Booking::where('driver_id', $driver->id)->latest()->get();
            // Driving references (from driving info step)
            $references = DriverReference::where('driver_id', $driver->id)
                ->orderBy('reference_number')
                ->get();
            // Driving location preference
            $locationPreference = DriverLocationPreference::where('driver_id', $driver->id)->first();
            // Driving states for admin editing (Bangladesh only, consistent with driver onboarding)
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

            return view('admin.driver.show', compact(
                'driver',
                'profile',
                'documents',
                'docMap',
                'bookings',
                'references',
                'locationPreference',
                'drivingStates',
                'selectedDrivingStateId'
            ));
        } catch (\Exception $e) {
            Log::error('Error loading driver profile: ' . $e->getMessage());
            return redirect()->route('admin.drivers.index')->with('error', 'Driver not found.');
        }
    }

    public function verificationSummary($id)
    {
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
            $documents = DriverDocument::where('driver_id', $driver->id)->latest()->get();
            $docMap = [
                'license' => $documents->where('type', 'license')->first(),
                'nid' => $documents->where('type', 'nid')->first(),
                'address' => $documents->where('type', 'address')->first(),
            ];
            
            // For NID, we might want to show front and back if they were uploaded separately,
            // but currently the system seems to have one 'nid' type.
            // We'll pass the available docs to the view.
            
            $references = DriverReference::where('driver_id', $driver->id)
                ->orderBy('reference_number')
                ->get();
                
            return view('admin.driver.verification_summary', compact(
                'driver',
                'profile',
                'docMap',
                'references'
            ));
        } catch (\Exception $e) {
            Log::error('Error loading verification summary: ' . $e->getMessage());
            return redirect()->route('admin.drivers.show', $id)->with('error', 'Unable to load verification summary.');
        }
    }

    public function downloadSummary($id)
    {
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
            $documents = DriverDocument::where('driver_id', $driver->id)->latest()->get();
            $docMap = [
                'license' => $documents->where('type', 'license')->first(),
                'nid' => $documents->where('type', 'nid')->first(),
                'address' => $documents->where('type', 'address')->first(),
            ];
            
            $references = DriverReference::where('driver_id', $driver->id)
                ->orderBy('reference_number')
                ->get();
                
            $pdf = Pdf::loadView('admin.driver.verification_summary', compact(
                'driver',
                'profile',
                'docMap',
                'references'
            ))->setPaper('a4', 'portrait');

            return $pdf->stream('Verification_Summary_' . $driver->id . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return redirect()->route('admin.drivers.show', $id)->with('error', 'Unable to generate PDF.');
        }
    }

    /**
     * Publicly accessible driver summary for WhatsApp attachments.
     */
    public function publicDownloadSummary($id, $token)
    {
        // Simple token validation (hash of ID and app key)
        $expectedToken = hash_hmac('sha256', $id, config('app.key'));
        if ($token !== $expectedToken) {
            abort(403, 'Invalid or expired download link.');
        }

        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
            $documents = DriverDocument::where('driver_id', $driver->id)->latest()->get();
            $docMap = [
                'license' => $documents->where('type', 'license')->first(),
                'nid' => $documents->where('type', 'nid')->first(),
                'address' => $documents->where('type', 'address')->first(),
            ];
            
            $references = DriverReference::where('driver_id', $driver->id)
                ->orderBy('reference_number')
                ->get();
                
            $pdf = Pdf::loadView('admin.driver.verification_summary', compact(
                'driver',
                'profile',
                'docMap',
                'references'
            ))->setPaper('a4', 'portrait');

            return $pdf->stream('Driver_Summary_' . $driver->id . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error generating Public PDF: ' . $e->getMessage());
            abort(404, 'Driver summary not found.');
        }
    }

    /**
     * Show driving info create page for an admin-created driver.
     */

    public function createDriving($driver)
    {
        $driver = User::where('role', 'driver')->findOrFail($driver);
        $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
        $references = DriverReference::where('driver_id', $driver->id)->orderBy('reference_number')->get();
        $drivingStates = DB::table('states')->where('country_id', 18)->orderBy('name')->select('id', 'name')->get();
        $selectedDrivingStateId = null;
        if ($profile && $profile->preferred_city) {
            $match = $drivingStates->firstWhere('name', $profile->preferred_city);
            if ($match)
                $selectedDrivingStateId = $match->id;
        }
        return view('admin.driver.create_driving', compact('driver', 'profile', 'references', 'drivingStates', 'selectedDrivingStateId'));
    }

    /**
     * Show documents upload page.
     */
    public function createDocuments($driver)
    {
        $driver = User::where('role', 'driver')->findOrFail($driver);
        return view('admin.driver.create_documents', compact('driver'));
    }

    /**
     * Handle final documents upload for admin-created driver (single form submission).
     */
    public function storeDocuments(Request $request, $driverId)
    {
        $request->validate([
            'license_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'nid_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'address_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        DB::beginTransaction();
        try {
            $driver = User::where('role', 'driver')->findOrFail($driverId);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);

            // profile picture
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $filename = time() . '_profile.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('driver-profiles', $driver->id . '/' . $filename, 'public');
                $profile->profile_picture = $path;
                $profile->save();

                // Sync to User avatar
                $driver->avatar = $path;
                $driver->save();
            }

            if ($request->hasFile('license_file')) {
                $file = $request->file('license_file');
                $path = $file->storeAs('driver-documents', $driver->id . '/license_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                DriverDocument::create(['driver_id' => $driver->id, 'type' => 'license', 'file_path' => $path, 'status' => 'approved']);
            }
            if ($request->hasFile('nid_file')) {
                $file = $request->file('nid_file');
                $path = $file->storeAs('driver-documents', $driver->id . '/nid_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                DriverDocument::create(['driver_id' => $driver->id, 'type' => 'nid', 'file_path' => $path, 'status' => 'approved']);
            }
            if ($request->hasFile('address_file')) {
                $file = $request->file('address_file');
                $path = $file->storeAs('driver-documents', $driver->id . '/address_' . time() . '.' . $file->getClientOriginalExtension(), 'public');
                DriverDocument::create(['driver_id' => $driver->id, 'type' => 'address', 'file_path' => $path, 'status' => 'approved']);
            }

            DB::commit();
            return redirect()->route('admin.drivers.index')->with('success', 'Driver created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing driver documents: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to upload documents.');
        }
    }

    public function updateProfile(Request $request, $id)
    {
        $driver = User::where('role', 'driver')->findOrFail($id);
        $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
        $tab = $request->input('tab', 'personal');

        if ($tab === 'personal') {
            // === Personal Info (registration step 1) ===
            // Allow admin to update only these personal fields; do not validate or change email here.
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'date_of_birth' => 'nullable|date',
                'nid_number' => 'nullable|string|max:32',
                'present_address' => 'nullable|string|max:2000',
                'permanent_address' => 'nullable|string|max:2000',
                'emergency_contact' => 'nullable|regex:/^[0-9]{7,30}$/',
            ]);

            DB::beginTransaction();
            try {
                // Update User table (do not change email here)
                $driver->update([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'] ?? $driver->phone,
                ]);

                // Update DriverProfile table with personal info fields
                $profileData = [
                    'nid_number' => $validated['nid_number'] ?? $profile->nid_number,
                    'present_address' => $validated['present_address'] ?? $profile->present_address,
                    'permanent_address' => $validated['permanent_address'] ?? $profile->permanent_address,
                    'emergency_contact' => $validated['emergency_contact'] ?? $profile->emergency_contact,
                ];

                if (!empty($validated['date_of_birth'])) {
                    try {
                        $profileData['date_of_birth'] = Carbon::parse($validated['date_of_birth'])->format('Y-m-d');
                    } catch (\Throwable $__) {
                        // Ignore parse errors and leave as-is
                    }
                }

                $profile->fill($profileData)->save();

                DB::commit();
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => true, 'driver_id' => $driver->id]);
                }
                // If caller requested next=driving/documents, redirect accordingly
                $next = $request->input('next');
                if ($next === 'driving') {
                    return redirect()->route('admin.drivers.create.driving', ['driver' => $driver->id])->with('success', 'Continue to driving info.');
                }
                if ($next === 'documents') {
                    return redirect()->route('admin.drivers.create.documents', ['driver' => $driver->id])->with('success', 'Continue to upload documents.');
                }
                return redirect()
                    ->route('admin.drivers.show', ['id' => $driver->id, 'tab' => 'personal'])
                    ->with('success', 'Personal information updated.');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error updating driver personal info: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Failed to update personal information.');
            }
        }

        if ($tab === 'driving') {
            // === Driving Info (registration step 2) ===
            $validated = $request->validate([
                'years_of_experience' => 'nullable|integer|min:0',
                'drivers_license' => 'nullable|string|max:255',
                'drivers_license_expiry' => 'nullable|date',
                'driving_state_id' => 'nullable|integer|exists:states,id',
                'push_notifications' => 'nullable|boolean',
                'email_notifications' => 'nullable|boolean',
                'location_sharing' => 'nullable|boolean',
                // References
                'reference1_name' => 'nullable|string|max:255',
                'reference1_relation' => 'nullable|string|max:255',
                'reference1_contact' => 'nullable|regex:/^[0-9]{7,30}$/',
                'reference2_name' => 'nullable|string|max:255',
                'reference2_relation' => 'nullable|string|max:255',
                'reference2_contact' => 'nullable|regex:/^[0-9]{7,30}$/',
            ]);

            DB::beginTransaction();
            try {
                $profileData = [
                    'years_of_experience' => $validated['years_of_experience'] ?? $profile->years_of_experience,
                    'push_notifications' => (bool) ($validated['push_notifications'] ?? $profile->push_notifications),
                    'email_notifications' => (bool) ($validated['email_notifications'] ?? $profile->email_notifications),
                    'location_sharing' => (bool) ($validated['location_sharing'] ?? $profile->location_sharing),
                ];

                if (!empty($validated['drivers_license'])) {
                    $profileData['drivers_license'] = $validated['drivers_license'];
                }
                if (!empty($validated['drivers_license_expiry'])) {
                    try {
                        $profileData['drivers_license_expiry'] = Carbon::parse($validated['drivers_license_expiry'])->format('Y-m-d');
                    } catch (\Throwable $__) {
                        // ignore parse error
                    }
                }

                // Driving location via state id -> name
                if (!empty($validated['driving_state_id'])) {
                    try {
                        $stateName = DB::table('states')
                            ->where('id', $validated['driving_state_id'])
                            ->value('name');
                        if ($stateName) {
                            $profileData['preferred_city'] = $stateName;
                            DriverLocationPreference::updateOrCreate(
                                ['driver_id' => $driver->id],
                                [
                                    'from_location' => $stateName,
                                    'to_location' => null,
                                    'priority' => 'High',
                                ]
                            );
                        }
                    } catch (\Throwable $__) {
                        // non-fatal
                    }
                }

                $profile->fill($profileData)->save();

                // Save references (similar to driver onboarding)
                try {
                    // Reference 1
                    if (
                        isset($validated['reference1_name']) ||
                        isset($validated['reference1_relation']) ||
                        isset($validated['reference1_contact'])
                    ) {
                        $ref1 = DriverReference::firstOrNew([
                            'driver_id' => $driver->id,
                            'reference_number' => 1,
                        ]);
                        $ref1->name = $validated['reference1_name'] ?? $ref1->name;
                        $ref1->relation = $validated['reference1_relation'] ?? $ref1->relation;
                        $ref1->contact_number = $validated['reference1_contact'] ?? $ref1->contact_number;
                        $ref1->status = $ref1->status ?? 'pending';
                        $ref1->save();
                    }

                    // Reference 2 (optional)
                    if (
                        isset($validated['reference2_name']) ||
                        isset($validated['reference2_relation']) ||
                        isset($validated['reference2_contact'])
                    ) {
                        $ref2 = DriverReference::firstOrNew([
                            'driver_id' => $driver->id,
                            'reference_number' => 2,
                        ]);
                        $ref2->name = $validated['reference2_name'] ?? $ref2->name;
                        $ref2->relation = $validated['reference2_relation'] ?? $ref2->relation;
                        $ref2->contact_number = $validated['reference2_contact'] ?? $ref2->contact_number;
                        $ref2->status = $ref2->status ?? 'pending';
                        $ref2->save();
                    }
                } catch (\Throwable $__) {
                    // ignore reference errors for now
                }

                DB::commit();
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => true]);
                }
                $next = $request->input('next');
                if ($next === 'documents') {
                    return redirect()->route('admin.drivers.create.documents', ['driver' => $driver->id])->with('success', 'Continue to upload documents.');
                }
                return redirect()
                    ->route('admin.drivers.show', ['id' => $driver->id, 'tab' => 'driving'])
                    ->with('success', 'Driving information updated.');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error updating driver driving info: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Failed to update driving information.');
            }
        }

        // Fallback: redirect back if tab not recognized
        return redirect()
            ->route('admin.drivers.show', ['id' => $driver->id, 'tab' => 'personal'])
            ->with('error', 'Unknown section.');
    }

    public function updateAvatar(Request $request, $id)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        DB::beginTransaction();
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);
            if ($driver->avatar && Storage::disk('public')->exists($driver->avatar)) {
                Storage::disk('public')->delete($driver->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $driver->avatar = $path;
            $driver->save();
            DB::commit();
            $tab = $request->input('tab', 'profile');
            return redirect()->route('admin.drivers.show', ['id' => $driver->id, 'tab' => $tab])->with('success', 'Profile image updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating driver avatar: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update profile image.');
        }
    }

    /**
     * Update only the online_status (visibility) for a driver profile.
     */
    public function updateOnlineStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'online_status' => 'required|boolean',
            ]);
            $driver = User::where('role', 'driver')->findOrFail($id);
            $profile = DriverProfile::firstOrCreate(['user_id' => $driver->id]);
            $profile->update(['online_status' => (bool) $request->boolean('online_status')]);

            // For AJAX toggles, respond with JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => true,
                    'online_status' => $profile->online_status,
                ]);
            }

            return redirect()->route('admin.drivers.index')->with('success', 'Driver visibility updated.');
        } catch (\Throwable $e) {
            Log::error('Error updating driver online status: ' . $e->getMessage());
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => false, 'message' => 'Failed to update visibility'], 500);
            }
            return redirect()->back()->with('error', 'Failed to update visibility');
        }
    }

    public function uploadDocument(Request $request, $id)
    {
        $request->validate([
            'type' => ['required', 'string', Rule::in(['license', 'nid', 'address'])],
            'file' => 'required|file|mimes:pdf,jpeg,png,jpg,webp|max:5120',
        ]);
        DB::beginTransaction();
        try {
            $driver = User::where('role', 'driver')->findOrFail($id);

            // If a document of this type exists, replace it
            $existing = DriverDocument::where('driver_id', $driver->id)
                ->where('type', $request->type)
                ->first();
            if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                Storage::disk('public')->delete($existing->file_path);
                $existing->delete();
            }

            $path = $request->file('file')->store('driver-documents', 'public');
            DriverDocument::create([
                'driver_id' => $driver->id,
                'type' => $request->type,
                'file_path' => $path,
                // Admin uploaded documents are approved by default
                'status' => 'approved',
            ]);

            DB::commit();
            DB::commit();
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true]);
            }
            $tab = $request->input('tab', 'documents');
            return redirect()->route('admin.drivers.show', ['id' => $driver->id, 'tab' => $tab])->with('success', 'Document uploaded.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error uploading driver document: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to upload document.');
        }
    }

    public function deleteDocument(Request $request, $id, $docId)
    {
        DB::beginTransaction();
        try {
            // Validate password confirmation (admin's current password)
            $request->validate([
                'password' => 'required|string',
            ]);
            if (!Auth::check() || !Hash::check($request->input('password'), Auth::user()->password)) {
                return redirect()->back()->with('error', 'Password is incorrect.');
            }

            $driver = User::where('role', 'driver')->findOrFail($id);
            $doc = DriverDocument::where('driver_id', $driver->id)->where('id', $docId)->firstOrFail();
            if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
                Storage::disk('public')->delete($doc->file_path);
            }
            $doc->delete();
            DB::commit();
            $tab = $request->input('tab', 'documents');
            return redirect()->route('admin.drivers.show', ['id' => $driver->id, 'tab' => $tab])->with('success', 'Document deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting driver document: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete document.');
        }
    }
}
