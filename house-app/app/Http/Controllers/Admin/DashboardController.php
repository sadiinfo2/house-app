<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Landlord / admin overview for the current month.
     *
     * Sample data stands in for the models a full build would add.
     */
    public function __invoke(Request $request): View
    {
        $month = 'আগস্ট ২০২৬';

        $stats = [
            ['label' => 'এই মাসে আদায়', 'value' => '৳৩৫,৫০০', 'sub' => 'লক্ষ্য ৳৪৪,৫০০-এর ৮০%', 'tone' => 'brand'],
            ['label' => 'বকেয়া', 'value' => '৳৯,০০০', 'sub' => '২টি ফ্ল্যাটে', 'tone' => 'due'],
            ['label' => 'সক্রিয় ভাড়াটিয়া', 'value' => '৪ জন', 'sub' => '৪টি ফ্ল্যাটে', 'tone' => 'plain'],
            ['label' => 'খালি ফ্ল্যাট', 'value' => '০', 'sub' => 'সব ভাড়া হয়েছে', 'tone' => 'ok'],
        ];

        // h = bar height as a percentage of the tallest month
        $bars = [
            ['m' => 'মার্চ', 'v' => '৳৩২,০০০', 'h' => 58],
            ['m' => 'এপ্রিল', 'v' => '৳৩৫,০০০', 'h' => 66],
            ['m' => 'মে', 'v' => '৳৩৪,০০০', 'h' => 63],
            ['m' => 'জুন', 'v' => '৳৩৮,০০০', 'h' => 78],
            ['m' => 'জুলাই', 'v' => '৳৪১,০০০', 'h' => 90],
            ['m' => 'আগস্ট', 'v' => '৳৪৪,০০০', 'h' => 100],
        ];

        $payments = [
            ['flat' => 'এ–১', 'tenant' => 'রহিম উদ্দিন', 'amount' => '৳১২,০০০', 'date' => '০৩ আগস্ট', 'status' => 'paid'],
            ['flat' => 'বি–১', 'tenant' => 'সালমা বেগম', 'amount' => '৳১৩,০০০', 'date' => '০৪ আগস্ট', 'status' => 'paid'],
            ['flat' => 'বি–২', 'tenant' => 'জহির আহমেদ', 'amount' => '৳৫,০০০', 'date' => '০৬ আগস্ট', 'status' => 'partial'],
            ['flat' => 'এ–২', 'tenant' => 'করিম মিয়া', 'amount' => '৳১০,৫০০', 'date' => '—', 'status' => 'due'],
        ];

        $dues = [
            ['flat' => 'এ–২', 'tenant' => 'করিম মিয়া', 'note' => '২ মাস বকেয়া', 'amount' => '৳২১,০০০'],
            ['flat' => 'বি–২', 'tenant' => 'জহির আহমেদ', 'note' => 'আগস্টের আংশিক', 'amount' => '৳৪,০০০'],
        ];

        return view('admin.dashboard', compact('month', 'stats', 'bars', 'payments', 'dues'));
    }
}
