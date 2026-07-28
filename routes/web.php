<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminDatasetController;
use App\Http\Controllers\AdminPortController;
use App\Http\Controllers\AdminAnalysisArticleController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CountrySyncController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\VisualizationController;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('datasets', AdminDatasetController::class)
        ->names('admin.datasets');

    Route::get('/', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('users', AdminUserController::class)
        ->names('admin.users');

    Route::resource('ports', AdminPortController::class)
         ->names('admin.ports');
    
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'index'])
        ->name('admin.dashboard');
Route::resource('articles', AdminAnalysisArticleController::class)
    ->names('admin.articles');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/countries', [CountryController::class, 'index'])->name('countries');
    Route::post('/country/store', [CountryController::class, 'store'])->name('countries.store');
    Route::get('/countries/sync', [CountrySyncController::class, 'sync']);

    Route::get('/weather', [WeatherController::class, 'index'])->name('weather');
    Route::get('/weather/{countryId}', [WeatherController::class, 'getWeather']);
    Route::get('/weather/data/{countryId}', [WeatherController::class, 'getWeather']);

    Route::get('/currency', [CurrencyController::class, 'index'])->name('currency');
    Route::post('/currency/convert', [CurrencyController::class, 'convert'])->name('currency.convert');

    Route::get('/news', [NewsController::class, 'index'])->name('news');
    Route::get('/ports', [PortController::class, 'index'])->name('ports');
    Route::get('/ports/data/{country}', [PortController::class, 'getPorts']);
    
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/data/{country}', [AnalyticsController::class, 'getData']);
    Route::get('/visualization', [VisualizationController::class, 'index'])->name('visualization');
    Route::get('/visualization/data/{country}', [VisualizationController::class, 'getTrendData']);
});


require __DIR__.'/auth.php';