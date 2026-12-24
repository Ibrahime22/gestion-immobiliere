<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiPropertyController;
use App\Http\Controllers\Api\ApiAuthController;

// Auth publique
Route::post('/auth/login', [ApiAuthController::class, 'login']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [ApiAuthController::class, 'me']);
    Route::post('/auth/logout', [ApiAuthController::class, 'logout']);
    
    // Propriétés
    Route::get('/properties', [ApiPropertyController::class, 'index']);
    Route::get('/properties/{id}', [ApiPropertyController::class, 'show']);
    Route::post('/properties', [ApiPropertyController::class, 'store']);
    Route::put('/properties/{id}', [ApiPropertyController::class, 'update']);
    Route::delete('/properties/{id}', [ApiPropertyController::class, 'destroy']);
});
