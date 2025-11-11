<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\AssessmentController; 
use App\Http\Controllers\ResponseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di sini berada di bawah prefix '/api' secara default.
|
*/

// --- PUBLIC ROUTES (NO AUTH REQUIRED) ---
Route::get('/ping', fn() => response()->json(['message' => 'API aktif 🚀']));

// Kunci: Pastikan route login dan register menggunakan method POST
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- PROTECTED ROUTES (REQUIRES AUTH:SANCTUM) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // User Info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Template
    // Menggunakan Route::resource untuk metode RESTful (index, store, show, update, destroy)
    Route::resource('templates', TemplateController::class)->only([
        'index', 'store', 'show', 'update', 'destroy'
    ]);

    // Assessment & Response
    Route::get('/assessments/active', [AssessmentController::class, 'active']);
    Route::post('/assessments/{id}/submit', [ResponseController::class, 'submit']);
    Route::get('/responses/{id}', [ResponseController::class, 'show']);
});
