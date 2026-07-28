<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RatingsController extends Controller
{
    public function index(Request $request)
    {
        // Load customers and drivers for selects (lightweight fields only)
        $customers = User::where('role', User::ROLE_CUSTOMER)
            ->orderBy('name')
            ->get(['id','name']);

        $drivers = User::where('role', User::ROLE_DRIVER)
            ->orderBy('name')
            ->get(['id','name']);

        // Aggregated lists for ALL customers and drivers with calculated averages
        $topCustomers = User::query()
            ->select([
                'users.id',
                'users.name',
                'users.block_rating',
                DB::raw('COALESCE(AVG(ratings.score), 0) as avg_score'),
                DB::raw('COUNT(ratings.id) as ratings_count'),
            ])
            ->leftJoin('ratings', function ($join) {
                $join->on('ratings.user_id', '=', 'users.id')
                    ->where('ratings.role', '=', 'customer');
            })
            ->where('users.role', User::ROLE_CUSTOMER)
            ->groupBy('users.id', 'users.name', 'users.block_rating')
            ->orderByDesc('avg_score')
            ->orderBy('users.id')
            ->get();

        $topDrivers = User::query()
            ->select([
                'users.id',
                'users.name',
                'users.block_rating',
                DB::raw('COALESCE(AVG(ratings.score), 0) as avg_score'),
                DB::raw('COUNT(ratings.id) as ratings_count'),
            ])
            ->leftJoin('ratings', function ($join) {
                $join->on('ratings.user_id', '=', 'users.id')
                    ->where('ratings.role', '=', 'driver');
            })
            ->where('users.role', User::ROLE_DRIVER)
            ->groupBy('users.id', 'users.name', 'users.block_rating')
            ->orderByDesc('avg_score')
            ->orderBy('users.id')
            ->get();

        return view('admin.ratings.index', compact('customers', 'drivers', 'topCustomers', 'topDrivers'));
    }

    public function create()
    {
        // Provide lightweight lists for the create page
        $customers = User::where('role', User::ROLE_CUSTOMER)
            ->orderBy('name')
            ->get(['id','name']);

        $drivers = User::where('role', User::ROLE_DRIVER)
            ->orderBy('name')
            ->get(['id','name']);

        return view('admin.ratings.create', compact('customers', 'drivers'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:customer,driver',
            'user_id' => 'required|exists:users,id',
            'score' => 'required|numeric|min:0|max:5',
        ]);

        // Ensure the user role matches
        $user = User::findOrFail($data['user_id']);
        if (($data['role'] === 'customer' && !$user->isCustomer()) || ($data['role'] === 'driver' && !$user->isDriver())) {
            return back()->with('error', 'Selected user does not match the chosen role.');
        }

        // Create a new rating entry to preserve history
        Rating::create([
            'user_id' => $data['user_id'],
            'role' => $data['role'],
            'score' => round($data['score'], 1),
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Rating updated.');
    }

    /**
     * Set or update a user's block rating value (customer or driver).
     */
    public function block(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'block_rating' => 'required|numeric|min:0|max:5',
        ]);

        $user = User::findOrFail($data['user_id']);

        $user->block_rating = round($data['block_rating'], 1);
        $user->save();

        return back()->with('success', 'Block rating saved.');
    }

    /**
     * Clear a user's block rating (unblock).
     */
    public function unblock(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($data['user_id']);

        $user->block_rating = null;
        $user->save();

        return back()->with('success', 'Block rating cleared.');
    }
}
