<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CountrySyncController;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/country/store', [CountryController::class, 'store']);

Route::get('/countries', [CountryController::class, 'index']);
Route::get('/countries/sync', [CountrySyncController::class, 'sync']);