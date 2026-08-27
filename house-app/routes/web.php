<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
|--------------------------------------------------------------------------
| Guest routes — user & admin login
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Tenant dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::middleware('admin')
    ->prefix('admin')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('admin.dashboard');

        // General site settings + subscription
        Route::get('settings', [SettingController::class, 'edit'])->name('admin.settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('admin.settings.update');

        // Homepage slider management
        Route::get('settings/slides', [SlideController::class, 'index'])->name('admin.slides.index');
        Route::get('settings/slides/create', [SlideController::class, 'create'])->name('admin.slides.create');
        Route::post('settings/slides', [SlideController::class, 'store'])->name('admin.slides.store');
        Route::get('settings/slides/{slide}/edit', [SlideController::class, 'edit'])->name('admin.slides.edit');
        Route::put('settings/slides/{slide}', [SlideController::class, 'update'])->name('admin.slides.update');
        Route::delete('settings/slides/{slide}', [SlideController::class, 'destroy'])->name('admin.slides.destroy');
        Route::post('settings/slides/{slide}/toggle', [SlideController::class, 'toggle'])->name('admin.slides.toggle');
        Route::post('settings/slides/{slide}/move/{dir}', [SlideController::class, 'move'])
            ->whereIn('dir', ['up', 'down'])
            ->name('admin.slides.move');
    });
