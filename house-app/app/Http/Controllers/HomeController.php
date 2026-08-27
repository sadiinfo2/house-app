<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Slide;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'slides' => Slide::query()->active()->ordered()->get(),
            'plans' => Plan::query()->active()->ordered()->get(),
        ]);
    }
}
