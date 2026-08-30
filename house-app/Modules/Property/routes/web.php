<?php

use Illuminate\Support\Facades\Route;
use Modules\Property\Http\Controllers\FloorController;
use Modules\Property\Http\Controllers\PropertyController;
use Modules\Property\Http\Controllers\UnitController;

Route::middleware('admin')
    ->prefix('admin')
    ->group(function () {
        Route::prefix('properties')->group(function () {
            Route::get('/', [PropertyController::class, 'index'])->middleware('permission:property.view')->name('admin.properties.index');
            Route::get('create', [PropertyController::class, 'create'])->middleware('permission:property.create')->name('admin.properties.create');
            Route::post('/', [PropertyController::class, 'store'])->middleware('permission:property.create')->name('admin.properties.store');
            Route::get('{property}', [PropertyController::class, 'show'])->middleware('permission:property.view')->name('admin.properties.show');
            Route::get('{property}/edit', [PropertyController::class, 'edit'])->middleware('permission:property.update')->name('admin.properties.edit');
            Route::put('{property}', [PropertyController::class, 'update'])->middleware('permission:property.update')->name('admin.properties.update');
            Route::delete('{property}', [PropertyController::class, 'destroy'])->middleware('permission:property.delete')->name('admin.properties.destroy');

            Route::middleware('permission:floor.view')->get('{property}/floors', [FloorController::class, 'options'])->name('admin.properties.floors.options');
            Route::middleware('permission:floor.create')->post('{property}/floors', [FloorController::class, 'store'])->name('admin.properties.floors.store');
            Route::middleware('permission:floor.update')->put('{property}/floors/{floor}', [FloorController::class, 'update'])->name('admin.properties.floors.update');
            Route::middleware('permission:floor.delete')->delete('{property}/floors/{floor}', [FloorController::class, 'destroy'])->name('admin.properties.floors.destroy');
            Route::middleware('permission:floor.update')->post('{property}/floors/{floor}/toggle', [FloorController::class, 'toggle'])->name('admin.properties.floors.toggle');
        });

        Route::prefix('units')->group(function () {
            Route::get('/', [UnitController::class, 'index'])->middleware('permission:unit.view')->name('admin.units.index');
            Route::get('create', [UnitController::class, 'create'])->middleware('permission:unit.create')->name('admin.units.create');
            Route::post('/', [UnitController::class, 'store'])->middleware('permission:unit.create')->name('admin.units.store');
            Route::get('{unit}', [UnitController::class, 'show'])->middleware('permission:unit.view')->name('admin.units.show');
            Route::get('{unit}/edit', [UnitController::class, 'edit'])->middleware('permission:unit.update')->name('admin.units.edit');
            Route::put('{unit}', [UnitController::class, 'update'])->middleware('permission:unit.update')->name('admin.units.update');
            Route::delete('{unit}', [UnitController::class, 'destroy'])->middleware('permission:unit.delete')->name('admin.units.destroy');
        });
    });
