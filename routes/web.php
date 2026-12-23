<?php
// FILE: routes/web.php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CyberSaleController;
use App\Http\Controllers\CyberServiceController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReconciliationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('login', [AuthController::class, 'show'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('services', CyberServiceController::class)->except('show');
    Route::resource('sales', CyberSaleController::class)->only('index', 'create', 'store');
    Route::resource('expenses', ExpenseController::class)->only('index', 'store');

    Route::get('reconciliation', [ReconciliationController::class, 'index'])->name('reconciliation.index');
    Route::post('reconciliation', [ReconciliationController::class, 'store'])->name('reconciliation.store');

    Route::get('reports', [DailyReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}', [DailyReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{report}/download', [DailyReportController::class, 'download'])->name('reports.download');
    Route::post('reports/{report}/regenerate', [DailyReportController::class, 'regenerate'])->name('reports.regenerate');
});