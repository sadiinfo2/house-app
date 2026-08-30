@extends('auth::layouts.auth', ['title' => 'ভাড়াটিয়া লগইন'])

@section('pitch')
    <h2>ভাড়ার হিসাব হাতের মুঠোয়।</h2>
    <p>লগইন করে দেখুন এই মাসে কত ভাড়া বাকি, কবে কী পরিশোধ করেছেন আর রশিদগুলো — সব এক জায়গায়।</p>
@endsection

@section('form')
    <p class="auth__kicker">ভাড়াটিয়া প্রবেশ</p>
    <h1>অ্যাকাউন্টে লগইন</h1>
    <p class="sub">রেজিস্টার করা ইমেইল ও পাসওয়ার্ড দিন।</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="field">
            <label for="email">ইমেইল</label>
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
            <a href="#">পাসওয়ার্ড ভুলে গেছেন?</a>
        </div>

        <button type="submit" class="btn btn--primary btn--block">লগইন</button>
    </form>

    <div class="auth__demo">
        ডেমো অ্যাকাউন্ট — ইমেইল <code>tenant@cube.test</code> · পাসওয়ার্ড <code>password</code>
    </div>

    <p class="auth__alt">
        বাড়িওয়ালা / অ্যাডমিন? <a href="{{ route('admin.login') }}">অ্যাডমিন প্যানেলে লগইন</a>
    </p>
@endsection
