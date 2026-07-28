<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offers = Coupon::orderBy('id', 'desc')->paginate(15);
        return view('admin.offers.index', compact('offers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.offers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required|in:percentage,flat',
            'value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        try {
            Coupon::create($request->all());
            return redirect()->route('admin.offers.index')->with('success', 'Offer created successfully.');
        } catch (\Exception $e) {
            Log::error('OfferController Store Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create offer.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $offer = Coupon::findOrFail($id);
        return view('admin.offers.edit', compact('offer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $offer = Coupon::findOrFail($id);
        
        $request->validate([
            'code' => 'required|unique:coupons,code,' . $id,
            'type' => 'required|in:percentage,flat',
            'value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        try {
            $offer->update($request->all());
            return redirect()->route('admin.offers.index')->with('success', 'Offer updated successfully.');
        } catch (\Exception $e) {
            Log::error('OfferController Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update offer.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $offer = Coupon::findOrFail($id);
            $offer->delete();
            return redirect()->route('admin.offers.index')->with('success', 'Offer deleted successfully.');
        } catch (\Exception $e) {
            Log::error('OfferController Destroy Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete offer.');
        }
    }

    /**
     * Toggle the active status of an offer.
     */
    public function toggleStatus($id)
    {
        try {
            $offer = Coupon::findOrFail($id);
            $offer->active = !$offer->active;
            $offer->save();
            return response()->json(['success' => true, 'active' => $offer->active]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
