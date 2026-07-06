<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CountryController;

Route::get('/', [DashboardController::class, 'index']);

Route::post('/country/store', [CountryController::class, 'store']);

Route::get('/countries', [CountryController::class, 'index']);