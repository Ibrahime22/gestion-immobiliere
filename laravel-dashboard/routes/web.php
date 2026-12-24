<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - Gestion Immobilière
|--------------------------------------------------------------------------
*/

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées
Route::middleware('auth')->group(function () {

    // Dashboard principal
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Propriétés (Biens immobiliers)
    Route::resource('properties', PropertyController::class);
    Route::get('properties/{property}/contracts', [PropertyController::class, 'contracts'])->name('properties.contracts');

    // Locataires
    Route::resource('tenants', TenantController::class);

    // Contrats de location
    Route::resource('contracts', ContractController::class);
    Route::patch('contracts/{contract}/terminate', [ContractController::class, 'terminate'])->name('contracts.terminate');

    // Paiements
    Route::resource('payments', PaymentController::class);
    Route::get('payments/pending', [PaymentController::class, 'pending'])->name('payments.pending');
});
