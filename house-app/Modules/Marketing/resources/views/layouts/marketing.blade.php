<!DOCTYPE html>
<html lang="bn">
<head>
    @include('partials.head', ['title' => $title ?? null])
</head>
<body>
    <nav class="nav">
        <div class="wrap nav__in">
            <a href="{{ route('home') }}">@include('partials.logo')</a>
            <div class="nav__links">
                <a href="#feat">ফিচার</a>
                <a href="#how">কীভাবে কাজ করে</a>
                <a href="#price">দাম</a>
                <a href="#faq">সাধারণ প্রশ্ন</a>
            </div>
            <div class="nav__actions">
                @include('partials.theme-toggle')
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn--ghost">ড্যাশবোর্ড</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--ghost">লগইন</a>
                    <a href="{{ route('login') }}" class="btn btn--primary">ফ্রি শুরু করুন</a>
                @endauth
            </div>
        </div>
    </nav>

    @yield('content')

    <div class="perf" aria-hidden="true"></div>
    <footer class="foot">
        <div class="wrap foot__in">
            <div class="foot__b">
                @include('partials.logo')
                <p>বাড়িওয়ালার জন্য ডিজিটাল ভাড়ার খাতা — ভাড়া, বকেয়া, বিল আর রশিদ এক জায়গায়। {{ $settings['footer.note'] ?? 'Cube Limited-এর একটি প্রোডাক্ট।' }}</p>
            </div>
            <div>
                <h4>প্রোডাক্ট</h4>
                <ul>
                    <li><a href="#feat">ফিচার</a></li>
                    <li><a href="#price">দাম</a></li>
                    <li><a href="#how">কীভাবে কাজ করে</a></li>
                </ul>
            </div>
            <div>
                <h4>যোগাযোগ</h4>
                <ul>
                    @if (!empty($settings['contact.email']))<li><a href="mailto:{{ $settings['contact.email'] }}">{{ $settings['contact.email'] }}</a></li>@endif
                    @if (!empty($settings['contact.phone']))<li><a href="#">{{ $settings['contact.phone'] }}</a></li>@endif
                    @if (!empty($settings['contact.address']))<li><a href="#">{{ $settings['contact.address'] }}</a></li>@endif
                </ul>
            </div>
            <div>
                <h4>প্রবেশ</h4>
                <ul>
                    <li><a href="{{ route('login') }}">ভাড়াটিয়া লগইন</a></li>
                    <li><a href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a></li>
                </ul>
            </div>
        </div>
        <div class="wrap foot__bar">
            <span>© {{ date('Y') }} Cube Limited। সর্বস্বত্ব সংরক্ষিত।</span>
            <span>গোপনীয়তা · শর্তাবলী</span>
        </div>
    </footer>

    <script src="{{ asset('js/cube.js') }}" defer></script>
</body>
</html>
