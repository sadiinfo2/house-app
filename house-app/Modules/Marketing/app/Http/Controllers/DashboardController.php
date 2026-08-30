<?php

namespace Modules\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * The tenant's own rent overview.
     *
     * Sample data stands in for the models a full build would add
     * (buildings, flats, leases, payments, utility bills).
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $lease = [
            'building' => 'বাড়ি ১২/বি, ধানমন্ডি',
            'flat' => 'বি–২',
            'rent' => '৳১২,০০০',
            'started_at' => 'জানুয়ারি ২০২৪',
            'deposit' => '৳২৪,০০০',
        ];

        $currentMonth = [
            'label' => 'আগস্ট ২০২৬',
            'rent' => '৳১২,০০০',
            'utility' => '৳১,৪৫০',
            'total' => '৳১৩,৪৫০',
            'status' => 'due', // paid | due | partial
            'due_date' => '০৫ আগস্ট',
        ];

        $utilities = [
            ['name' => 'বিদ্যুৎ', 'reading' => '৪২ ইউনিট', 'amount' => '৳৮৯০'],
            ['name' => 'গ্যাস', 'reading' => 'নির্ধারিত', 'amount' => '৳৪০০'],
            ['name' => 'পানি', 'reading' => 'ভাগ অংশ', 'amount' => '৳১৬০'],
        ];

        $history = [
            ['month' => 'জুলাই ২০২৬', 'amount' => '৳১৩,২০০', 'paid_on' => '০৩ জুলাই', 'method' => 'বিকাশ', 'status' => 'paid'],
            ['month' => 'জুন ২০২৬', 'amount' => '৳১৩,০৫০', 'paid_on' => '০৪ জুন', 'method' => 'নগদ', 'status' => 'paid'],
            ['month' => 'মে ২০২৬', 'amount' => '৳১২,৮০০', 'paid_on' => '০৬ মে', 'method' => 'বিকাশ', 'status' => 'paid'],
            ['month' => 'এপ্রিল ২০২৬', 'amount' => '৳১২,৫০০', 'paid_on' => '০২ এপ্রিল', 'method' => 'ব্যাংক', 'status' => 'paid'],
        ];

        return view('marketing::dashboard', compact('user', 'lease', 'currentMonth', 'utilities', 'history'));
    }
}
