<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Admin routes only. Reseller routes are loaded from routes/web.php
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'             => \App\Http\Middleware\AdminMiddleware::class,
            'api.key'           => \App\Http\Middleware\ApiKeyMiddleware::class,
            'reseller.panel'    => \App\Http\Middleware\EnsureResellerPanel::class,
            'reseller.customer' => \App\Http\Middleware\EnsureResellerCustomer::class,
        ]);

        $middleware->group('api', [
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // If on a reseller domain, stay on that domain
            if (app()->bound('current_reseller')) {
                return redirect('/login');
            }

            return redirect()->guest(route('login'));
        });
    })->create();