<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Fetch all customers for client-side DataTables (search/sort/paginate on UI)
            $customers = User::where('role', 'customer')
                ->latest()
                ->get();

            return view('admin.customer.index', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error fetching customers: '.$e->getMessage());
            return redirect()->back()->with('error', 'Unable to fetch customers.');
        }
    }

    public function create()
    {
        return view('admin.customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        DB::beginTransaction();

        try {
            $customer = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => bcrypt($request->password),
                'role'     => 'customer', // Forced role
                'status'   => 'active',
            ]);

            DB::commit();

            return redirect()->route('admin.customers.index')
                ->with('success', 'Customer created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating customer: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to create customer.');
        }
    }

    public function edit($id)
    {
        try {
            $customer = User::where('role', 'customer')->findOrFail($id);
            return view('admin.customer.edit', compact('customer'));
        } catch (\Exception $e) {
            Log::error('Error fetching customer for edit: '.$e->getMessage());
            return redirect()->route('admin.customers.index')
                ->with('error', 'Customer not found.');
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $customer = User::where('role', 'customer')->findOrFail($id);

            $request->validate([
                'name'  => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'email' => 'required|email|unique:users,email,' . $customer->id,
            ]);

            $customer->update($request->only('name', 'email', 'phone'));

            DB::commit();

            return redirect()->route('admin.customers.show', $customer->id)
                ->with('success', 'Customer updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating customer: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update customer.');
        }
    }

    public function destroy(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $customer = User::where('role', 'customer')->findOrFail($id);

            // Validate password confirmation (admin's current password)
            $request->validate([
                'password' => 'required|string',
            ]);

            if (!Auth::check() || !Hash::check($request->input('password'), Auth::user()->password)) {
                return redirect()->back()->with('error', 'Password is incorrect.');
            }

            $customer->delete();

            DB::commit();

            return redirect()->route('admin.customers.index')
                ->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting customer: '.$e->getMessage());
            return redirect()->route('admin.customers.index')
                ->with('error', 'Failed to delete customer.');
        }
    }

    public function toggleStatus($id)
    {
        DB::beginTransaction();

        try {
            $customer = User::where('role', 'customer')->findOrFail($id);

            $customer->status = $customer->status === 'active' ? 'inactive' : 'active';
            $customer->save();

            DB::commit();

            return redirect()->route('admin.customers.index')
                ->with('success', 'Customer status updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error toggling customer status: '.$e->getMessage());
            return redirect()->route('admin.customers.index')
                ->with('error', 'Failed to update customer status.');
        }
    }

    public function show($id)
    {
        try {
            $customer = User::where('role', 'customer')->findOrFail($id);
            $bookings = $customer->bookings()->latest()->get();
            return view('admin.customer.show', compact('customer', 'bookings'));
        } catch (\Exception $e) {
            Log::error('Error loading customer profile: '.$e->getMessage());
            return redirect()->route('admin.customers.index')->with('error', 'Customer not found.');
        }
    }

    public function updateAvatar(Request $request, $id)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $customer = User::where('role', 'customer')->findOrFail($id);

            // Delete old avatar if exists
            if ($customer->avatar && Storage::disk('public')->exists($customer->avatar)) {
                Storage::disk('public')->delete($customer->avatar);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $customer->avatar = $path;
            $customer->save();

            DB::commit();

            return redirect()->route('admin.customers.show', $customer->id)
                ->with('success', 'Profile image updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating customer avatar: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update profile image.');
        }
    }
}
