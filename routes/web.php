<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HotspotController;

// =================== USER SIDE ===================
Route::get('/', [PackageController::class, 'index']);
Route::resource('packages', PackageController::class);

// ----------------- SIMULATION FLOW -----------------
Route::prefix('payments')->group(function () {
    Route::get('/create/{package}', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/{payment}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
    Route::get('/{payment}/success', [PaymentController::class, 'success'])->name('payments.success');
    Route::get('/{payment}/status', [PaymentController::class, 'checkStatus'])->name('payments.status');
});

// In your routes file (web.php)
Route::post('/payments/{payment}/pay', [PaymentController::class, 'initiateStkPush'])->name('payments.pay');

// ----------------- REAL DARAJA STK FLOW -----------------
Route::prefix('mpesa')->group(function () {
    Route::post('/initiate/{payment}', [PaymentController::class, 'initiateStkPush'])
        ->middleware(['throttle:6,1']) // Limit to 6 requests per minute
        ->name('payments.mpesa.initiate');
    
    Route::post('/callback', [PaymentController::class, 'mpesaCallback'])
        ->middleware(['mpesa.verify']) // Custom middleware to verify M-Pesa requests
        ->name('payments.mpesa.callback');
});

// =================== ADMIN SIDE ===================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('admin.payments.index');
});

// =================== HOTSPOT SIDE ===================
Route::get('/hotspot', [HotspotController::class, 'showPackages'])->name('hotspot.packages');
Route::post('/hotspot/connect', [HotspotController::class, 'connect'])->name('hotspot.connect');
