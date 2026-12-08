<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisionWorkController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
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
        Route::post('/customers/{customer}/interactions', [CustomerController::class, 'storeInteraction'])->name('customers.interactions.store');
        Route::patch('/crm-interactions/{interaction}/status', [CustomerController::class, 'updateComplaintStatus'])->name('crm-interactions.update-status');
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

    // Invoice
    Route::middleware('role:admin')->group(function () {
        Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
        Route::patch('/invoices/{invoice}/payment-status', [InvoiceController::class, 'updatePaymentStatus'])->name('invoices.payment-status');
        Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payments.store');
    });
    Route::middleware('role:admin,management')->group(function () {
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    });

    // Notifikasi Internal
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Riwayat Aktivitas
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Laporan
    Route::middleware('role:admin,management')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    });

    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])
        ->middleware('role:admin,management')
        ->name('settings.index');
    Route::middleware('role:admin')->group(function () {
        Route::post('/settings/company', [SettingController::class, 'updateCompany'])->name('settings.company');
        Route::post('/settings/templates', [SettingController::class, 'saveTemplate'])->name('settings.templates');
        Route::post('/settings/divisions', [SettingController::class, 'saveDivision'])->name('settings.divisions');
        Route::post('/settings/categories', [SettingController::class, 'saveCategory'])->name('settings.categories');
        Route::post('/settings/item-statuses', [SettingController::class, 'saveItemStatus'])->name('settings.item-statuses');
        Route::get('/settings/users/create', [SettingController::class, 'createUser'])->name('settings.users.create');
        Route::post('/settings/users', [SettingController::class, 'saveUser'])->name('settings.users');
        Route::get('/settings/users/{user}/edit', [SettingController::class, 'editUser'])->name('settings.users.edit');
        Route::put('/settings/users/{user}', [SettingController::class, 'updateUser'])->name('settings.users.update');
    });
});
