<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketing\Http\Controllers\DashboardController;
use Modules\Marketing\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');

/*
|--------------------------------------------------------------------------
| Tenant dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');
