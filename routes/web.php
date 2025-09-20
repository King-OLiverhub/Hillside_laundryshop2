<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;

Route::get('/', fn() => redirect('/login'));

// -------------------
// Auth routes
// -------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// -------------------
// Protected routes
// -------------------
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Point of Sales (POS)
    Route::resource('pos', TransactionController::class)->only(['index', 'store']);

    // Inventory
    Route::resource('inventory', InventoryController::class)->only(['index', 'store']);

    // Customers
    Route::resource('customers', CustomerController::class)->only(['index', 'store']);

    // Reports
    Route::get('sales/reports', [ReportController::class, 'sales'])->name('sales.reports');
    Route::get('inventory/reports', [ReportController::class, 'inventory'])->name('inventory.reports');

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/pos/pdf/today', [TransactionController::class, 'pdfToday'])->name('pos.pdf.today');
});
