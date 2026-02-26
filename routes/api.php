<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RideController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\WalletController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rides - Common
    Route::get('/rides/my-rides', [RideController::class, 'myRides']);
    Route::get('/rides/{ride}', [RideController::class, 'show']);
    Route::post('/rides/{ride}/cancel', [RideController::class, 'cancel']);

    // Rides - Client
    Route::middleware('client')->group(function () {
        Route::post('/rides', [RideController::class, 'store']);
    });

    // Rides - Driver
    Route::middleware('driver')->group(function () {
        Route::get('/rides/available', [RideController::class, 'available']);
        Route::post('/rides/{ride}/accept', [RideController::class, 'accept']);
        Route::post('/rides/{ride}/start', [RideController::class, 'start']);
        Route::post('/rides/{ride}/complete', [RideController::class, 'complete']);
        Route::get('/rides/active-ride', [RideController::class, 'activeRide']);

        // Driver specific
        Route::get('/driver/profile', [DriverController::class, 'profile']);
        Route::put('/driver/profile', [DriverController::class, 'updateProfile']);
        Route::post('/driver/toggle-online', [DriverController::class, 'toggleOnlineStatus']);
        Route::get('/driver/statistics', [DriverController::class, 'statistics']);
    });

    // Wallet (for drivers mainly)
    Route::get('/wallet', [WalletController::class, 'index']);
    Route::get('/wallet/transactions', [WalletController::class, 'transactions']);
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
});

