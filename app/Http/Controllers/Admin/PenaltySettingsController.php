<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenaltySetting;
use App\Models\CancellationReason;

class PenaltySettingsController extends Controller
{
    private $predefinedReasons = [
        'late_cancellation_penalty' => 'Late Cancellation Penalty'
    ];

    public function index()
    {
        $penalties = PenaltySetting::orderByDesc('id')->get();
        // Pass predefined reasons to the view to build the dropdown
        $reasons = $this->predefinedReasons;

        $customerReasons = CancellationReason::where('type', 'customer')->get();
        $driverReasons = CancellationReason::where('type', 'driver')->get();

        return view('admin.settings.penalty', compact('penalties', 'reasons', 'customerReasons', 'driverReasons'));
    }

    public function storeReason(Request $request)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:255',
            'type' => 'required|in:customer,driver',
            'is_active' => 'nullable|boolean',
            'apply_penalty' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active') ? true : false;
        $data['apply_penalty'] = $request->has('apply_penalty') ? true : false;

        CancellationReason::create($data);

        return redirect()->route('admin.penalty-settings.index')->with('success', 'Cancellation reason added successfully.');
    }

    public function updateReason(Request $request, CancellationReason $reason)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:255',
            'type' => 'required|in:customer,driver',
            'is_active' => 'nullable|boolean',
            'apply_penalty' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active') ? true : false;
        $data['apply_penalty'] = $request->has('apply_penalty') ? true : false;

        $reason->update($data);

        return redirect()->route('admin.penalty-settings.index')->with('success', 'Cancellation reason updated successfully.');
    }

    public function destroyReason(CancellationReason $reason)
    {
        $reason->delete();
        return redirect()->route('admin.penalty-settings.index')->with('success', 'Cancellation reason deleted successfully.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slug' => 'required|string|in:' . implode(',', array_keys($this->predefinedReasons)),
            'type' => 'required|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['name'] = $this->predefinedReasons[$data['slug']];
        $data['is_active'] = $request->has('is_active') ? true : false;
        
        PenaltySetting::create($data);

        return redirect()->route('admin.penalty-settings.index')->with('success', 'Penalty setting created successfully.');
    }

    public function update(Request $request, PenaltySetting $penaltySetting)
    {
        $data = $request->validate([
            'slug' => 'required|string|in:' . implode(',', array_keys($this->predefinedReasons)),
            'type' => 'required|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['name'] = $this->predefinedReasons[$data['slug']];
        $data['is_active'] = $request->has('is_active') ? true : false;

        $penaltySetting->update($data);

        return redirect()->route('admin.penalty-settings.index')->with('success', 'Penalty setting updated successfully.');
    }

    public function destroy(PenaltySetting $penaltySetting)
    {
        $penaltySetting->delete();
        return redirect()->route('admin.penalty-settings.index')->with('success', 'Penalty setting deleted successfully.');
    }
}
