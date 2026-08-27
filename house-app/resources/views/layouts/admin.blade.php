<!DOCTYPE html>
<html lang="bn">
<head>
    @include('partials.head', ['title' => 'অ্যাডমিন প্যানেল'])
</head>
<body>
@php
    $navMain = [
        ['label' => 'ড্যাশবোর্ড', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'M3 12 12 4l9 8M5 10v10h14V10'],
        ['label' => 'বাড়ি ও ফ্ল্যাট', 'route' => null, 'match' => null, 'icon' => 'M4 20V8l7-4 7 4v12M9 20v-6h6v6'],
        ['label' => 'ভাড়াটিয়া', 'route' => null, 'match' => null, 'icon' => 'M16 18v-2a4 4 0 0 0-8 0v2M12 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6'],
        ['label' => 'আদায়', 'route' => null, 'match' => null, 'icon' => 'M3 7h18v10H3zM3 11h18M7 15h4'],
        ['label' => 'ইউটিলিটি বিল', 'route' => null, 'match' => null, 'icon' => 'M13 2 4 14h7l-1 8 9-12h-7z'],
        ['label' => 'রিপোর্ট', 'route' => null, 'match' => null, 'icon' => 'M4 20V4M4 20h16M8 16V10M13 16V6M18 16v-4'],
    ];
    $navSite = [
        ['label' => 'সাইট সেটিংস', 'route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.2.63.77 1.06 1.43 1.06H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z'],
        ['label' => 'হোমপেজ স্লাইডার', 'route' => 'admin.slides.index', 'match' => 'admin.slides.*', 'icon' => 'M3 5h18v14H3zM8 12h8M8 9h8M8 15h5'],
    ];
@endphp
<div class="shell">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}">@include('partials.logo', ['invert' => true])</a>

        <div class="side__label">ব্যবস্থাপনা</div>
        <nav class="side__nav">
            @foreach ($navMain as $item)
                <a href="{{ $item['route'] ? route($item['route']) : '#' }}"
                   class="{{ $item['match'] && request()->routeIs($item['match']) ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="side__label">কনফিগারেশন</div>
        <nav class="side__nav">
            @foreach ($navSite as $item)
                <a href="{{ route($item['route']) }}"
                   class="{{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="side__foot">Cube Limited · সংস্করণ ১.০</div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="side__toggle" type="button" data-menu-toggle aria-label="মেনু">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="topbar__title">@yield('title', 'ড্যাশবোর্ড')</span>
            <span class="topbar__spacer"></span>
            @hasSection('month')
                <span class="topbar__month">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
                    @yield('month')
                </span>
            @endif
            @include('partials.theme-toggle')
            <div class="topbar__user">
                <span class="topbar__avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="linkbtn">লগআউট</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash" role="status">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="flash flash--error" role="alert">
                    কিছু তথ্য ঠিক করতে হবে — নিচের ফর্ম দেখুন।
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('js/cube.js') }}" defer></script>
</body>
</html>
