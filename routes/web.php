<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukUmkmController;
use App\Http\Controllers\PublicProdukController;
use Illuminate\Support\Facades\Route;

// Katalog Publik (tanpa login)
Route::get('/', [PublicProdukController::class, 'index'])->name('katalog.index');
Route::get('/produk/{produk}', [PublicProdukController::class, 'show'])->name('katalog.show');

// Autentikasi (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Kelola Data Produk UMKM & Export PDF (wajib login)
Route::middleware('auth')->prefix('admin/produk')->group(function () {
    Route::get('/export-pdf', [ProdukUmkmController::class, 'exportPdf'])
        ->name('produk.exportPdf');

    Route::get('/', [ProdukUmkmController::class, 'index'])->name('produk.index');
    Route::get('/create', [ProdukUmkmController::class, 'create'])->name('produk.create');
    Route::post('/', [ProdukUmkmController::class, 'store'])->name('produk.store');
    Route::get('/{produk}/edit', [ProdukUmkmController::class, 'edit'])->name('produk.edit');
    Route::put('/{produk}', [ProdukUmkmController::class, 'update'])->name('produk.update');
    Route::delete('/{produk}', [ProdukUmkmController::class, 'destroy'])->name('produk.destroy');
});