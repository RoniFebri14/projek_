<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Route untuk halaman utama atau dashboard
Route::get('/dashboard', function () {
    return view('home.dashboard'); // Pastikan view 'home.dashboard' ada
})->name('dashboard');

// Menambahkan resource routes untuk kasir, pelanggan, dan produk
Route::resource('kasir', KasirController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('produk', ProdukController::class);
Route::resource('transaksi', TransaksiController::class);
