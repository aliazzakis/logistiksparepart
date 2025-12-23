<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('spareparts', SparepartController::class);
        Route::patch('/spareparts/{sparepart}/stock', [SparepartController::class, 'updateStock'])->name('spareparts.stock');
        Route::resource('customers', CustomerController::class);
    });

    Route::resource('deliveries', DeliveryController::class);
    Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.status');
    Route::post('/deliveries/calculate-route', [DeliveryController::class, 'calculateRoute'])->name('deliveries.calculate-route');
    Route::get('/deliveries/{delivery}/invoice/{customer}', [DeliveryController::class, 'printInvoice'])->name('deliveries.invoice');
});
