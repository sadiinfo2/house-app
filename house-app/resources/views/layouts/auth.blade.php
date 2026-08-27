<!DOCTYPE html>
<html lang="bn">
<head>
    @include('partials.head', ['title' => $title ?? 'লগইন'])
</head>
<body>
    <div class="auth">
        <div class="auth__brandside">
            <a href="{{ route('home') }}" class="auth__back">← হোম পেজে ফিরুন</a>
            <a href="{{ route('home') }}" style="position:relative;z-index:1">@include('partials.logo', ['invert' => true])</a>
            <div class="auth__pitch">
                @yield('pitch')
            </div>
            <div class="auth__meta">Cube Limited-এর একটি প্রোডাক্ট · © {{ date('Y') }}</div>
        </div>
        <div class="auth__formside">
            <div class="auth__form">
                @yield('form')
            </div>
        </div>
    </div>
    <script src="{{ asset('js/cube.js') }}" defer></script>
</body>
</html>
