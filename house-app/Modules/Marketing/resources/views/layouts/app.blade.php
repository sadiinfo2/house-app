<!DOCTYPE html>
<html lang="bn">
<head>
    @include('partials.head', ['title' => $title ?? 'ড্যাশবোর্ড'])
</head>
<body>
<div class="main" style="min-height:100vh">
    <header class="topbar">
        <a href="{{ route('dashboard') }}">@include('partials.logo')</a>
        <span class="topbar__spacer"></span>
        <span class="topbar__month">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
            আগস্ট ২০২৬
        </span>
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

    <main class="content" style="max-width:1000px;margin-inline:auto;width:100%">
        @yield('content')
    </main>
</div>
<script src="{{ asset('js/cube.js') }}" defer></script>
</body>
</html>
