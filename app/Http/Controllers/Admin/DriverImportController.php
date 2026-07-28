<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverLocationPreference;
use App\Models\DriverReference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class DriverImportController extends Controller
{
    /**
     * Preview the Excel file and extract valid rows.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // max 10MB
        ]);

        try {
            $file = $request->file('file');
            $data = Excel::toArray(new \stdClass(), $file);

            if (empty($data) || empty($data[0])) {
                return response()->json(['success' => false, 'message' => 'The uploaded file is empty.']);
            }

            $rows = $data[0];
            $validRows = [];

            // Assuming row 0 is a title and row 1 contains headers based on the sheet sample.
            // We will start iterating from row 2.
            $startRowIndex = 2;

            // Track within the file to prevent duplicates existing strictly inside the same sheet
            $seenPhones = [];
            $seenNids = [];
            $skippedRows = [];

            for ($i = $startRowIndex; $i < count($rows); $i++) {
                $row = $rows[$i];

                // Columns: ['SL', 'Date:', 'Driver Name', 'Driver Phone', 'DOB', 'PHOTO', 'NID', 'Driving License', 'Address', 'Reference 1', 'Number 1', 'Reference 2', 'Number 2', 'Signe Up', 'Aria', 'comment']
                $sl = $row[0] ?? '-';
                $name = $row[2] ?? null;
                $phone = $row[3] ?? null;
                $nid = $row[6] ?? null;

                // A driver is valid if they have at least a phone number
                $cleanPhone = $phone ? preg_replace('/\D+/', '', $phone) : null;

                if (!$cleanPhone) {
                    // Track as skipped for missing phone
                    $skippedRows[] = [
                        'sl' => $sl,
                        'name' => $name ?? 'Unknown',
                        'phone' => $phone ?? '-',
                        'reason' => 'Missing Phone'
                    ];
                    continue;
                }

                // Convert '0' NIDs to null for consistent checking
                if ($nid === 0 || $nid === '0' || $nid === 'NaN') {
                    $nid = null;
                }

                $isDuplicate = false;

                // 1. Check Phone
                if (in_array($cleanPhone, $seenPhones) || User::where('phone', $cleanPhone)->exists()) {
                    $isDuplicate = true;
                }

                // 2. Check NID (if available)
                if (!$isDuplicate && $nid) {
                    if (
                        in_array($nid, $seenNids) || User::whereHas('driverProfile', function ($query) use ($nid) {
                            $query->where('nid_number', $nid);
                        })->exists()
                    ) {
                        $isDuplicate = true;
                    }
                }

                if ($isDuplicate) {
                    $skippedRows[] = [
                        'sl' => $sl,
                        'name' => $name ?? 'Unknown',
                        'phone' => $phone ?? '-',
                        'reason' => 'Duplicate Found'
                    ];
                    continue;
                }

                // Register as seen for the rest of the file
                $seenPhones[] = $cleanPhone;
                if ($nid) {
                    $seenNids[] = $nid;
                }

                // Ensure name isn't completely empty, default to "Unknown" if missing
                if (empty(trim($name))) {
                    $name = 'Unknown Driver';
                }

                $validRows[] = [
                    'sl' => $sl,
                    'name' => $name,
                    'phone' => $cleanPhone,
                    'dob' => $row[4] ?? null,
                    'nid_number' => $nid,
                    'driving_license' => $row[7] ?? null,
                    'address' => $row[8] ?? null,
                    'reference1' => $row[9] ?? null,
                    'number1' => $row[10] ?? null,
                    'reference2' => $row[11] ?? null,
                    'number2' => $row[12] ?? null,
                    'aria' => $row[14] ?? null,
                ];
            }

            return response()->json([
                'success' => true,
                'total_found' => count($rows) - $startRowIndex,
                'valid_rows' => $validRows,
                'skipped_rows' => $skippedRows,
                'count' => count($validRows)
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error reading file: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Process a single row from the Excel file (called via AJAX).
     */
    public function importRow(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'nid_number' => 'nullable|string',
            'dob' => 'nullable',
            'driving_license' => 'nullable',
            'address' => 'nullable',
            'reference1' => 'nullable',
            'number1' => 'nullable',
            'reference2' => 'nullable',
            'number2' => 'nullable',
            'aria' => 'nullable',
        ]);

        try {
            // Null check zeros
            $isZero = fn($val) => $val === 0 || $val === '0' || $val == 'NaN';

            $nid = $isZero($data['nid_number']) ? null : $data['nid_number'];
            $address = $isZero($data['address']) ? null : $data['address'];
            $drivingLicense = $isZero($data['driving_license']) ? null : $data['driving_license'];
            $dobRaw = $isZero($data['dob']) ? null : $data['dob'];
            $aria = $isZero($data['aria']) ? null : $data['aria'];

            // Parse DOB
            $dobParsed = null;
            if ($dobRaw) {
                try {
                    // Expected format like 30.10.1984
                    $dobParsed = Carbon::createFromFormat('d.m.Y', $dobRaw)->format('Y-m-d');
                } catch (\Exception $e) {
                    $dobParsed = null; // fallback if invalid date format
                }
            }

            // Reference parsing (e.g. "Wife- Hasi Akter")
            $parseRef = function ($refStr, $numStr) {
                if (empty($refStr) || $refStr === 0 || $refStr === '0')
                    return null;
                $parts = explode('-', $refStr, 2);
                $cleanNum = preg_replace('/\D+/', '', $numStr);
                return [
                    'relation' => trim($parts[0] ?? explode(' ', $refStr)[0]),
                    'name' => trim($parts[1] ?? $refStr),
                    'contact' => $cleanNum ?: '00000000000' // fallback if empty
                ];
            };

            $ref1 = $parseRef($data['reference1'] ?? null, $data['number1'] ?? null);
            $ref2 = $parseRef($data['reference2'] ?? null, $data['number2'] ?? null);

            // Double check duplicate before insertion (API level safety)
            if (User::where('phone', $data['phone'])->exists()) {
                return response()->json(['success' => false, 'message' => 'Duplicate phone']);
            }
            if (
                $nid && User::whereHas('driverProfile', function ($q) use ($nid) {
                    $q->where('nid_number', $nid);
                })->exists()
            ) {
                return response()->json(['success' => false, 'message' => 'Duplicate NID']);
            }

            // Create User
            $user = User::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'password' => Hash::make('12345678'),
                'role' => User::ROLE_DRIVER,
                'status' => 'inactive',
            ]);

            // Create Profile
            $user->driverProfile()->create([
                'driver_status' => 'pending',
                'nid_number' => $nid,
                'present_address' => $address,
                'permanent_address' => $address, // Maps to Address if available
                'date_of_birth' => $dobParsed,
                'drivers_license' => $drivingLicense,
                'emergency_contact' => $ref1 ? $ref1['contact'] : null, // Mapped to primary reference
                'preferred_city' => $aria, // Maps Aria to driving location if available
            ]);

            // Create References
            if ($ref1) {
                DriverReference::create([
                    'driver_id' => $user->id,
                    'reference_number' => 1,
                    'name' => $ref1['name'],
                    'relation' => $ref1['relation'],
                    'contact_number' => $ref1['contact'],
                    'status' => 'pending'
                ]);
            }
            if ($ref2) {
                DriverReference::create([
                    'driver_id' => $user->id,
                    'reference_number' => 2,
                    'name' => $ref2['name'],
                    'relation' => $ref2['relation'],
                    'contact_number' => $ref2['contact'],
                    'status' => 'pending'
                ]);
            }

            return response()->json([
                'success' => true,
                'driver' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
