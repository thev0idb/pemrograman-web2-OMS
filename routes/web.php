<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');

Route::middleware(['tenant.db', 'guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/daftar', [OnboardingController::class, 'create'])->name('onboarding.create');
Route::post('/daftar', [OnboardingController::class, 'store'])->name('onboarding.store');

Route::middleware(['tenant.db', 'auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('produk/import', [ProductController::class, 'import'])->name('produk.import');
    Route::resource('produk', ProductController::class)->except('show');
    Route::post('stok/masuk', [StockController::class, 'in'])->name('stok.in');
    Route::post('stok/keluar', [StockController::class, 'out'])->name('stok.out');

    Route::get('karyawan/import', [EmployeeController::class, 'showImport'])->name('karyawan.import');
    Route::post('karyawan/import', [EmployeeController::class, 'doImport'])->name('karyawan.doImport');
    Route::resource('karyawan', EmployeeController::class)->except(['edit', 'show', 'update', 'destroy']);
    Route::patch('karyawan/{karyawan}/kredensial', [EmployeeController::class, 'updateCredentials'])->name('karyawan.credentials');
    Route::patch('karyawan/{karyawan}/status', [EmployeeController::class, 'toggleStatus'])->name('karyawan.status');

    Route::get('penjualan', [SaleController::class, 'index'])->name('penjualan.index');
    Route::get('penjualan/export/excel', [SaleController::class, 'exportExcel'])->name('penjualan.excel');
    Route::get('penjualan/export/pdf', [SaleController::class, 'exportPdf'])->name('penjualan.pdf');
});
