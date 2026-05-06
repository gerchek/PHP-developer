<?php

use App\Http\Controllers\JokeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/jokes'));
Route::get('/jokes', [JokeController::class, 'index']);
