<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('dashboard.title')) · অ্যাডমিন প্যানেল</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @livewireStyles
    @stack('styles')
</head>
<body>
@php
    $nav = [
        ['label' => __('nav.dashboard'), 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
        ['label' => __('nav.properties'), 'match' => 'admin.properties.*|admin.units.*', 'children' => [
            ['label' => __('property.all_properties'), 'route' => 'admin.properties.index', 'match' => 'admin.properties.index'],
            ['label' => __('property.add_property'), 'route' => 'admin.properties.create', 'match' => 'admin.properties.create'],
            ['label' => __('nav.units'), 'route' => 'admin.units.index', 'match' => 'admin.units.*'],
        ]],
        ['label' => 'ভাড়াটিয়া', 'route' => 'admin.tenants.index', 'match' => 'admin.tenants.*'],
        ['label' => 'চুক্তি', 'route' => 'admin.agreements.index', 'match' => 'admin.agreements.*'],
        ['label' => 'ভাড়া ব্যবস্থাপনা', 'match' => 'admin.rent-invoices.*|admin.payments.*|admin.due-list.*', 'children' => [
            ['label' => 'ভাড়ার ইনভয়েস', 'route' => 'admin.rent-invoices.index', 'match' => 'admin.rent-invoices.*'],
            ['label' => 'পেমেন্ট', 'route' => 'admin.payments.index', 'match' => 'admin.payments.*'],
            ['label' => 'বকেয়া তালিকা', 'route' => 'admin.due-list.index', 'match' => 'admin.due-list.*'],
        ]],
        ['label' => 'ইউটিলিটি বিল', 'route' => 'admin.utility-bills.index', 'match' => 'admin.utility-bills.*'],
        ['label' => 'হিসাব', 'match' => 'admin.income.*|admin.expenses.*|admin.accounts.*', 'children' => [
            ['label' => 'আয়', 'route' => 'admin.income.index', 'match' => 'admin.income.*'],
            ['label' => 'ব্যয়', 'route' => 'admin.expenses.index', 'match' => 'admin.expenses.*'],
            ['label' => 'অ্যাকাউন্ট', 'route' => 'admin.accounts.index', 'match' => 'admin.accounts.*'],
        ]],
        ['label' => 'রক্ষণাবেক্ষণ', 'route' => 'admin.maintenance.index', 'match' => 'admin.maintenance.*'],
        ['label' => 'ভেন্ডর', 'route' => 'admin.vendors.index', 'match' => 'admin.vendors.*'],
        ['label' => 'রিপোর্ট', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
        ['label' => __('nav.users_and_roles'), 'match' => 'admin.users.*|admin.roles.*', 'children' => [
            ['label' => __('nav.users'), 'route' => 'admin.users.index', 'match' => 'admin.users.*'],
            ['label' => __('nav.roles'), 'route' => 'admin.roles.index', 'match' => 'admin.roles.*'],
        ]],
        ['label' => 'নোটিফিকেশন', 'route' => 'admin.notifications.index', 'match' => 'admin.notifications.*'],
        ['label' => __('nav.configuration'), 'match' => 'admin.settings.*|admin.slides.*', 'children' => [
            ['label' => __('nav.site_settings'), 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*'],
            ['label' => __('nav.homepage_slider'), 'route' => 'admin.slides.index', 'match' => 'admin.slides.*'],
        ]],
    ];

    $isActive = fn (string $pattern) => collect(explode('|', $pattern))->contains(fn ($p) => request()->routeIs($p));
@endphp

<div class="d-flex align-items-stretch">
    <aside class="pms-sidebar bg-dark d-none d-lg-flex flex-column flex-shrink-0 p-3">
        @include('admin::layouts.partials.sidebar-nav', ['nav' => $nav, 'isActive' => $isActive])
    </aside>

    <div class="offcanvas offcanvas-start bg-dark text-bg-dark d-lg-none" tabindex="-1" id="pmsSidebarOffcanvas">
        <div class="offcanvas-header">
            <span class="text-white fw-semibold">অ্যাডমিন প্যানেল</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-3 pt-0">
            @include('admin::layouts.partials.sidebar-nav', ['nav' => $nav, 'isActive' => $isActive])
        </div>
    </div>

    <div class="pms-content flex-grow-1">
        <div class="d-lg-none bg-white border-bottom p-2 sticky-top d-flex align-items-center justify-content-between">
            <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#pmsSidebarOffcanvas">
                ☰ {{ __('nav.menu') }}
            </button>
            @include('admin::layouts.partials.language-switcher')
        </div>

        <header class="bg-white border-bottom px-3 py-2 d-none d-lg-flex align-items-center justify-content-between sticky-top">
            <h1 class="h5 mb-0">@yield('title', __('dashboard.title'))</h1>
            <div class="d-flex align-items-center gap-2">
                @include('admin::layouts.partials.language-switcher')
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <span class="badge rounded-circle bg-primary">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->getRoleNames()->implode(', ') }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">{{ __('nav.logout') }}</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="p-3 p-lg-4">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ __('common.fix_errors_below') }}
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>
