<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisionWorkController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Data Pelanggan
    Route::middleware('role:admin,management')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    Route::middleware('role:admin,management')->group(function () {
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    });

    // Order Masuk & Monitoring Order
    Route::middleware('role:admin,management')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/monitoring-order', [OrderController::class, 'monitoring'])->name('monitoring.index');
        Route::get('/attachments/{attachment}/download', [OrderController::class, 'downloadAttachment'])->name('attachments.download');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });

    Route::middleware('role:admin,management')->group(function () {
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });

    // Pekerjaan Divisi
    Route::get('/division-work', [DivisionWorkController::class, 'index'])->name('division-work.index');
    Route::get('/division-work/{orderItem}', [DivisionWorkController::class, 'show'])->name('division-work.show');
    Route::middleware('role:admin,division')->group(function () {
        Route::get('/division-work/{orderItem}/edit', [DivisionWorkController::class, 'edit'])->name('division-work.edit');
        Route::patch('/division-work/{orderItem}/status', [DivisionWorkController::class, 'updateStatus'])->name('division-work.update-status');
    });

    // Riwayat Aktivitas
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});
