<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===============================
// HALAMAN AWAL
// ===============================
Route::get('/', function () {
    return view('welcome');
});

// ===============================
// DASHBOARD (SETELAH LOGIN)
// ===============================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===============================
// ROUTE YANG WAJIB LOGIN
// ===============================
Route::middleware('auth')->group(function () {

    // ===============================
    // PROFILE (SEMUA ROLE)
    // ===============================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ===============================
    // ADMIN ONLY
    // ===============================
    Route::middleware('role:admin')->group(function () {

        // CRUD PRODUK
        Route::resource('products', ProductController::class);

        // ===============================
        // LAPORAN PENJUALAN (ADMIN)
        // ===============================
        Route::get('/reports/daily', [ReportController::class, 'daily'])
            ->name('reports.daily');

        Route::get('/reports/monthly', [ReportController::class, 'monthly'])
            ->name('reports.monthly');
    });

    // ===============================
    // ADMIN & KASIR
    // ===============================
    Route::middleware('role:admin,kasir')->group(function () {

        Route::resource('transactions', TransactionController::class)
            ->only([
                'index',   // riwayat transaksi
                'create',  // halaman kasir
                'store',   // simpan transaksi
                'show',    // detail / struk
            ]);
    });
});

// ===============================
// AUTH ROUTES (BREEZE)
// ===============================
require __DIR__.'/auth.php';
