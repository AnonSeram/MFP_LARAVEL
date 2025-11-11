<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Auth\AuthenticationException;
// IMPORT MIDDLEWARE KUSTOM
use App\Http\Middleware\RedirectIfUnauthenticated; // <--- BARIS INI TAMBAHAN

return Application::configure(basePath: dirname(__DIR__))
    // ... withRouting ...
    ->withMiddleware(function (Middleware $middleware): void {
        /**
         * Middleware API
         */
        $middleware->api(prepend: [
            HandleCors::class,
            EnsureFrontendRequestsAreStateful::class,
        ]);

        /**
         * Middleware Web
         */
        $middleware->web(append: [
            EnsureFrontendRequestsAreStateful::class,
        ]);
        
        // Ganti alias 'auth' dengan Middleware kustom Anda
        $middleware->alias([
            'auth' => RedirectIfUnauthenticated::class, // <--- REVISI UTAMA DI SINI
            // 'auth' => \Illuminate\Auth\Middleware\Authenticate::class, // Ini bawaannya
        ]);

    })
    // ... withExceptions (kode Anda yang sudah benar) ...
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Token hilang atau tidak valid.'
                ], 401);
            }
        });
    })
    ->create();