<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class EnsureDriverRegistrationPrompted
{
    /**
     * Handle an incoming request.
     * If the authenticated driver has not been prompted for registration (one-time),
     * redirect them to the registration page. For AJAX/JSON requests return a JSON
     * response with a redirect key.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->role === User::ROLE_DRIVER) {
            if (empty($user->driver_registration_prompted_at)) {
                // Allow the explicit register route itself to be accessed
                if ($request->routeIs('driver.register') || $request->routeIs('driver.register.post') || $request->routeIs('driver.register.driving') || $request->routeIs('driver.register.driving.post') || $request->routeIs('driver.post-register-docs') || $request->routeIs('driver.post-register-docs.skip') || $request->routeIs('driver.upload-document')) {
                    return $next($request);
                }

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'redirect' => route('driver.register')
                    ], 403);
                }

                return redirect()->route('driver.register');
            }
        }

        return $next($request);
    }
}
