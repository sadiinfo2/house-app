<?php

namespace Modules\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Admin\Models\Slide;
use Modules\Billing\Models\Plan;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('marketing::welcome', [
            'slides' => Slide::query()->active()->ordered()->get(),
            'plans' => Plan::query()->active()->ordered()->get(),
        ]);
    }
}
