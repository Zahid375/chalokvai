<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Verified;
use App\Models\User;

class VerificationController extends Controller
{
    public function verify(Request $request, $id)
    {
        $user = Auth::user() ?? User::find($id);
        if (! $user) abort(404);

        if ($user->hasVerifiedEmail()) {
            return redirect('/');
        }

        $user->markEmailAsVerified();
        event(new Verified($user));

        return redirect('/')->with('verified', true);
    }

    public function resend(Request $request)
    {
        $user = Auth::user();
        if (! $user) return redirect('/login');
        if ($user->hasVerifiedEmail()) return back();

        $user->sendEmailVerificationNotification();
        return back()->with('resent', true);
    }
}
