<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Dapat diakses admin & staf
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Khusus staf cabang: input transaksi
    // (didefinisikan sebelum /transactions/{transaction} agar "create" tidak dianggap ID)
    Route::middleware('role:staff')->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    });

    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::patch('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.status');

    // Khusus admin pusat
    Route::middleware('role:admin')->group(function () {
        Route::resource('services', ServiceController::class)->except(['index', 'show']);
        Route::resource('branches', BranchController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    });
});
