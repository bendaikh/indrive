<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DriverManagementController;
use App\Http\Controllers\Admin\RideManagementController;
use App\Http\Controllers\Admin\SettingsController;

Route::get('/', function () {
    return redirect('/admin/login');
});

// Admin authentication routes (public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin routes (protected by auth and admin middleware)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    
    // Driver Management
    Route::get('/drivers', [DriverManagementController::class, 'index'])->name('drivers.index');
    Route::get('/drivers/{driver}', [DriverManagementController::class, 'show'])->name('drivers.show');
    Route::post('/drivers/{driver}/approve', [DriverManagementController::class, 'approve'])->name('drivers.approve');
    Route::post('/drivers/{driver}/reject', [DriverManagementController::class, 'reject'])->name('drivers.reject');
    Route::post('/drivers/{driver}/suspend', [DriverManagementController::class, 'suspend'])->name('drivers.suspend');
    Route::post('/drivers/{driver}/reactivate', [DriverManagementController::class, 'reactivate'])->name('drivers.reactivate');
    
    // Rides
    Route::get('/rides', [RideManagementController::class, 'index'])->name('rides.index');
    Route::get('/rides/{ride}', [RideManagementController::class, 'show'])->name('rides.show');
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

