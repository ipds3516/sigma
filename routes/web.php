<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PriceDataController;
use App\Http\Controllers\IphController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/data-harga', [PriceDataController::class, 'index'])->name('data-harga');
Route::get('/data-harga/export', [PriceDataController::class, 'exportCsv'])->name('data-harga.export');
Route::get('/iph', [IphController::class, 'index'])->name('iph');
Route::get('/perubahan-harga', [DashboardController::class, 'priceChanges'])->name('perubahan-harga');
Route::view('/tentang', 'tentang')->name('tentang');