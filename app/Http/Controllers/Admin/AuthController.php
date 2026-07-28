<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === User::ROLE_ADMIN)
                return redirect()->route('admin.dashboard');
            if ($user->role === User::ROLE_DRIVER)
                return redirect()->route('driver.dashboard');
            return redirect()->route('customer.dashboard');
        }
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_ADMIN,
            'status' => 'active',
        ]);

        Auth::login($user);
        session()->flash('clear_local_storage', true);
        return redirect()->route('admin.dashboard');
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
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Proactively check account status to provide a clear warning for inactive users
        $lookup = User::where('email', $data['email'])->first();

        if ($lookup && $lookup->status && $lookup->status !== 'active') {
            $msg = ($lookup->name ?: 'The user') . ' is not active. Contact with the authority.';
            return back()->with('warning', $msg)->withErrors(['account' => $msg])->withInput($request->except('password'));
        }

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if (Auth::attempt($credentials)) {
            session()->flash('clear_local_storage', true);
            return redirect()->route('admin.dashboard');
        }

        // Attach invalid credentials to password field so it shows near the password input
        return back()->withErrors(['password' => 'Invalid credentials'])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
