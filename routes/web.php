<?php

use App\Http\Controllers\BulogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IphController;
use App\Http\Controllers\PriceDataController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/data-harga', [PriceDataController::class, 'index'])->name('data-harga');
Route::get('/data-harga/export', [PriceDataController::class, 'exportCsv'])->name('data-harga.export');
Route::get('/iph', [IphController::class, 'index'])->name('iph');
Route::get('/perubahan-harga', [DashboardController::class, 'priceChanges'])->name('perubahan-harga');
Route::get('/laporan-bulog', [BulogController::class, 'index'])->name('laporan-bulog');
Route::get('/tentang', fn () => Inertia::render('Tentang'))->name('tentang');
Route::get('/pengembangan', fn () => Inertia::render('Pengembangan'))->name('pengembangan');
