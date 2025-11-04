<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StokAkanDibeliController;
use App\Http\Controllers\StokDibeliController;
use App\Http\Controllers\RiwayatPembelianController;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Redirect Root
|--------------------------------------------------------------------------
*/
Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('loginProcess');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED (ALL USERS)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // MASTER DATA (bisa diakses admin/petugas)
    Route::resource('/produk', ProductController::class);
    Route::resource('/kategori', CategoryController::class);

    // STOK MASUK & KELUAR
    Route::controller(StokController::class)->group(function () {
        Route::prefix('/stok-masuk')->group(function () {
            Route::get('/', 'stokMasuk')->name('stok-masuk');
            Route::get('/tambah-stok-masuk', 'addInStock')->name('add-stock-in');
            Route::post('/tambah-stok-masuk', 'stockInProcess');
        });

        Route::prefix('/stok-keluar')->group(function () {
            Route::get('/', 'stokKeluar')->name('stok-keluar');
            Route::get('/tambah-stok-keluar', 'addOutStock')->name('add-stock-out');
            Route::post('/tambah-stok-keluar', 'stockOutProcess');
        });
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

        // MANAJEMEN USER
        Route::resource('users', UserController::class)->names('admin.users');
    });

/*
|--------------------------------------------------------------------------
| PETUGAS ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->group(function () {

        // DASHBOARD PETUGAS
        Route::get('/dashboard', fn() => view('petugas.dashboard'))->name('petugas.dashboard');

        // STOK AKAN DIBELI
        Route::resource('stok-akan-dibeli', StokAkanDibeliController::class)
            ->names('petugas.stok-akan-dibeli');

        // BELI SEMUA
        Route::post('stok-akan-dibeli/beli-semua', [StokAkanDibeliController::class, 'beliSemua'])
            ->name('petugas.stok-akan-dibeli.beli-semua');

        // PROSES (upload bukti pembelian)
        Route::get('stok-akan-dibeli/{id}/proses', [StokAkanDibeliController::class, 'formProses'])
            ->name('petugas.stok-akan-dibeli.proses');

        Route::post('stok-akan-dibeli/{id}/proses', [StokAkanDibeliController::class, 'storeProses'])
            ->name('petugas.stok-akan-dibeli.proses.store');


        // RIWAYAT PEMBELIAN
        Route::get('riwayat-pembelian', [RiwayatPembelianController::class, 'index'])
            ->name('petugas.riwayat-pembelian.index');
    });
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // STOK AKAN DIBELI (HAK ADMIN)
        Route::resource('stok-akan-dibeli', StokAkanDibeliController::class)
            ->names('admin.stok-akan-dibeli');
    });

Route::get('/bukti_pembelian/{filename}', function ($filename) {
        $path = public_path('bukti_pembelian/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    })->name('bukti_pembelian.show');



Route::resource('riwayat-pembelian', RiwayatPembelianController::class);
