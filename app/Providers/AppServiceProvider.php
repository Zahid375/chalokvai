<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enforce strict mode to prevent N+1 queries in development
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(!app()->isProduction());

        // Share `$hasActiveBooking` across customer views so headers/sections can hide "New Booking"
        View::composer(['customer.*'], function ($view) {
            $hasActiveBooking = false;
            try {
                if (Auth::check()) {
                    $statuses = ['in_progress', 'completed', 'complete'];
                    $hasActiveBooking = \App\Models\Booking::where('user_id', Auth::id())
                        ->whereIn('booking_status', $statuses)
                        ->where(function ($q) {
                            $q->whereNull('payment_status')->orWhere('payment_status', 'pending');
                        })
                        ->whereNull('cancelled_at')
                        ->exists();
                }
            } catch (\Throwable $e) {
                $hasActiveBooking = false;
            }
            $view->with('hasActiveBooking', $hasActiveBooking);
        });
    }
}
