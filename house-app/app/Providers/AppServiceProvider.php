<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\Admin\Models\Setting;
use Modules\Auth\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // super-admin bypasses every permission check.
        Gate::before(fn (User $user) => $user->hasRole('super-admin') ? true : null);

        // Send already-authenticated visitors of the login pages to the
        // right home screen for their role.
        RedirectIfAuthenticated::redirectUsing(function (Request $request) {
            return $request->user()?->isAdmin()
                ? route('admin.dashboard')
                : route('dashboard');
        });

        // Site settings available to the marketing site and the settings screen.
        // Composed on the concrete views (not just the layout) because a child
        // view is evaluated before its @extends layout runs.
        View::composer(['marketing::welcome', 'marketing::layouts.marketing', 'admin::settings.edit'], function ($view) {
            $view->with('settings', Setting::allKeyed());
        });

        // @bn($number) → Bengali numerals
        Blade::directive('bn', fn ($expression) => "<?php echo \\App\\Support\\Num::bn($expression); ?>");
    }
}
