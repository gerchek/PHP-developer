<?php

use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\TrackController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

Route::get('/login',  [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/api/track', [TrackController::class, 'store']);

Route::get('/demo', DemoController::class);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class);
    Route::get('/api/stats/hourly',  [StatsController::class, 'hourly']);
    Route::get('/api/stats/cities',  [StatsController::class, 'cities']);
    Route::get('/api/stats/summary', [StatsController::class, 'summary']);
});
