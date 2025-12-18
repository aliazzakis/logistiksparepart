<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\DeliveryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login or dashboard
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Authenticated users)
Route::middleware('auth')->group(function () {
    
    // Dashboard - All roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Suppliers - Admin & Staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });

    // Spareparts - Admin & Staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('spareparts', SparepartController::class);
        Route::patch('/spareparts/{sparepart}/stock', [SparepartController::class, 'updateStock'])->name('spareparts.stock');
    });

    // Locations - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('locations', LocationController::class);
    });

    // Routes (Graph edges) - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('routes', RouteController::class)->except(['show']);
    });

    // Deliveries - All roles (with conditional access in controller)
    Route::resource('deliveries', DeliveryController::class);
    Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.status');
    Route::post('/deliveries/calculate-route', [DeliveryController::class, 'calculateRoute'])->name('deliveries.calculate-route');
});
