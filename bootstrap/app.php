<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
    // register route middleware
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
        'driver.prompted' => \App\Http\Middleware\EnsureDriverRegistrationPrompted::class,
    ]);

    $middleware->redirectUsersTo(function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user) {
            if ($user->role === 'admin') {
                return route('admin.dashboard');
            } elseif ($user->role === 'driver') {
                return route('driver.home');
            } elseif ($user->role === 'customer') {
                return route('customer.dashboard');
            }
        }
        return '/';
    });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
