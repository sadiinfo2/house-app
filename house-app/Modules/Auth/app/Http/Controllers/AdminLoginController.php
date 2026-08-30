<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function create(): View
    {
        return view('auth::admin-login');
    }

    /**
     * Authenticate an administrator and open the admin panel.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।'])
                ->onlyInput('email');
        }

        if (! $request->user()->isAdmin()) {
            Auth::logout();

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'এই অ্যাকাউন্টের অ্যাডমিন অনুমতি নেই।'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }
}
