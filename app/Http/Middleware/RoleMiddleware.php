<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:admin') or middleware('role:driver')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect('/');
        }

        if ($user->role !== $role) {
            // Redirect to their own dashboard if they have a different role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'You cannot access that section.');
            } elseif ($user->role === 'driver') {
                return redirect()->route('driver.home')->with('error', 'You cannot access that section.');
            } elseif ($user->role === 'customer') {
                return redirect()->route('customer.dashboard')->with('error', 'You cannot access that section.');
            }
            
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
