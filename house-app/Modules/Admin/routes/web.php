<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\RoleController;
use Modules\Admin\Http\Controllers\SettingController;
use Modules\Admin\Http\Controllers\SlideController;
use Modules\Admin\Http\Controllers\UserController;

Route::middleware('admin')
    ->prefix('admin')
    ->group(function () {
        Route::livewire('/', 'admin.dashboard')->name('admin.dashboard');

        // Users & roles
        Route::get('users', [UserController::class, 'index'])
            ->middleware('permission:users.manage')
            ->name('admin.users.index');
        Route::get('roles', [RoleController::class, 'index'])
            ->middleware('permission:roles.manage')
            ->name('admin.roles.index');

        // General site settings + subscription
        Route::middleware('permission:settings.manage')->group(function () {
            Route::get('settings', [SettingController::class, 'edit'])->name('admin.settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('admin.settings.update');
        });

        // Homepage slider management
        Route::middleware('permission:slides.manage')->prefix('settings/slides')->group(function () {
            Route::get('/', [SlideController::class, 'index'])->name('admin.slides.index');
            Route::get('create', [SlideController::class, 'create'])->name('admin.slides.create');
            Route::post('/', [SlideController::class, 'store'])->name('admin.slides.store');
            Route::get('{slide}/edit', [SlideController::class, 'edit'])->name('admin.slides.edit');
            Route::put('{slide}', [SlideController::class, 'update'])->name('admin.slides.update');
            Route::delete('{slide}', [SlideController::class, 'destroy'])->name('admin.slides.destroy');
            Route::post('{slide}/toggle', [SlideController::class, 'toggle'])->name('admin.slides.toggle');
            Route::post('{slide}/move/{dir}', [SlideController::class, 'move'])
                ->whereIn('dir', ['up', 'down'])
                ->name('admin.slides.move');
        });
    });
