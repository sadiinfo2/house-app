<?php

// All application routes now live in their respective modules:
// Modules/Auth, Modules/Admin, Modules/Billing, Modules/Marketing, Modules/Property.

use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::post('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, SetLocale::SUPPORTED_LOCALES, true), 404);

    session(['locale' => $locale]);

    return back();
})->name('language.switch');
