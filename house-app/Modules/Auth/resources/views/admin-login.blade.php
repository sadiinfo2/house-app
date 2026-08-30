@extends('auth::layouts.auth', ['title' => 'অ্যাডমিন লগইন'])

@section('pitch')
    <h2>অ্যাডমিন প্যানেল</h2>
    <p>বাড়ি, ফ্ল্যাট, ভাড়াটিয়া, মাসিক আদায় ও বকেয়া — পুরো ব্যবস্থাপনা এক ড্যাশবোর্ড থেকে।</p>
@endsection

@section('form')
    <p class="auth__kicker">সীমিত প্রবেশ</p>
    <h1>অ্যাডমিন লগইন</h1>
    <p class="sub">শুধু অনুমোদিত অ্যাডমিন অ্যাকাউন্ট এখানে ঢুকতে পারবে।</p>

    <form method="POST" action="{{ route('admin.login') }}" novalidate>
        @csrf

        <div class="field">
            <label for="email">অ্যাডমিন ইমেইল</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            @error('email')<span class="err">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="password">পাসওয়ার্ড</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password')<span class="err">{{ $message }}</span>@enderror
        </div>

        <div class="auth__row">
            <label><input type="checkbox" name="remember" value="1"> মনে রাখুন</label>
        </div>

        <button type="submit" class="btn btn--primary btn--block">অ্যাডমিন প্যানেলে ঢুকুন</button>
    </form>

    <div class="auth__demo">
        ডেমো অ্যাডমিন — ইমেইল <code>admin@cube.test</code> · পাসওয়ার্ড <code>password</code>
    </div>

    <p class="auth__alt">
        ভাড়াটিয়া? <a href="{{ route('login') }}">ভাড়াটিয়া লগইনে যান</a>
    </p>
@endsection
