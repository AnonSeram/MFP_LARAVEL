<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class RedirectIfUnauthenticated extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Jika request tidak mengharapkan JSON (misalnya, request browser biasa)
        // DAN request BUKAN dari API (jalur '/api/*')
        if (! $request->expectsJson() && ! $request->is('api/*')) {
            // Maka, kembalikan ke route 'login' (ini untuk web)
            // Hapus baris ini jika Anda tidak memiliki route 'login' di web.php
            // return route('login'); 
            
            // Karena ini API, kita pastikan return null
            return route('login'); // Biarkan ini jika Anda punya route 'login' web
        }

        // Untuk request API atau request yang mengharapkan JSON, kembalikan NULL.
        // Ini akan memungkinkan exception handler di bootstrap/app.php menangani 401 Unauthenticated.
        return null; 
    }
}