<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PriceDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/data-harga', [PriceDataController::class, 'index']);
