@extends('layouts.admin')

@section('title', 'সাইট সেটিংস')

@section('content')
@php
    $v = fn (string $key, string $settingKey) => old($key, $settings[$settingKey] ?? '');
    $checked = fn (string $key, string $settingKey) => old($key, ($settings[$settingKey] ?? '0') === '1' ? '1' : '') ? 'checked' : '';
@endphp

<div class="settings-grid">
    <div>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="stack">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card__head"><h3>ব্র্যান্ড</h3></div>
                <div class="form-field">
                    <label for="site_name">সাইটের নাম</label>
                    <input type="text" id="site_name" name="site_name" value="{{ $v('site_name', 'site.name') }}" required>
                    @error('site_name')<span class="form-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card">
                <div class="card__head"><h3>হোমপেজ হিরো</h3></div>

                <div class="form-field">
                    <label for="hero_eyebrow">উপরের ছোট লেখা (eyebrow)</label>
                    <input type="text" id="hero_eyebrow" name="hero_eyebrow" value="{{ $v('hero_eyebrow', 'hero.eyebrow') }}">
                    @error('hero_eyebrow')<span class="form-err">{{ $message }}</span>@enderror
                </div>

                <div class="form-field">
                    <label for="hero_heading">প্রধান শিরোনাম</label>
                    <textarea id="hero_heading" name="hero_heading" rows="2" required>{{ $v('hero_heading', 'hero.heading') }}</textarea>
                    @error('hero_heading')<span class="form-err">{{ $message }}</span>@enderror
                </div>

                <div class="form-field">
                    <label for="hero_subheading">উপ-শিরোনাম</label>
                    <textarea id="hero_subheading" name="hero_subheading" rows="3" required>{{ $v('hero_subheading', 'hero.subheading') }}</textarea>
                    @error('hero_subheading')<span class="form-err">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="hero_cta_primary">প্রধান বাটন</label>
                        <input type="text" id="hero_cta_primary" name="hero_cta_primary" value="{{ $v('hero_cta_primary', 'hero.cta_primary_label') }}" required>
                        @error('hero_cta_primary')<span class="form-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label for="hero_cta_secondary">দ্বিতীয় বাটন</label>
                        <input type="text" id="hero_cta_secondary" name="hero_cta_secondary" value="{{ $v('hero_cta_secondary', 'hero.cta_secondary_label') }}">
                        @error('hero_cta_secondary')<span class="form-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-field">
                    <label for="hero_trust">নিচের আস্থার লাইন</label>
                    <input type="text" id="hero_trust" name="hero_trust" value="{{ $v('hero_trust', 'hero.trust_text') }}">
                    @error('hero_trust')<span class="form-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card">
                <div class="card__head">
                    <h3>স্লাইডার</h3>
                    <a href="{{ route('admin.slides.index') }}">স্লাইড সম্পাদনা →</a>
                </div>

                <label class="form-check">
                    <input type="checkbox" name="slider_enabled" value="1" {{ $checked('slider_enabled', 'slider.enabled') }}>
                    হোমপেজে স্লাইডার দেখাও
                </label>
                <label class="form-check">
                    <input type="checkbox" name="slider_autoplay" value="1" {{ $checked('slider_autoplay', 'slider.autoplay') }}>
                    অটো-প্লে চালু রাখো
                </label>

                <div class="form-field" style="max-width:240px">
                    <label for="slider_interval">স্লাইড বদলের ব্যবধান (মিলিসেকেন্ড)</label>
                    <input type="number" id="slider_interval" name="slider_interval" min="2000" max="20000" step="500"
                           value="{{ old('slider_interval', $settings['slider.interval'] ?? 6000) }}" required>
                    @error('slider_interval')<span class="form-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card">
                <div class="card__head"><h3>যোগাযোগ ও ফুটার</h3></div>
                <div class="form-row">
                    <div class="form-field">
                        <label for="contact_email">ইমেইল</label>
                        <input type="email" id="contact_email" name="contact_email" value="{{ $v('contact_email', 'contact.email') }}">
                        @error('contact_email')<span class="form-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label for="contact_phone">ফোন</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="{{ $v('contact_phone', 'contact.phone') }}">
                        @error('contact_phone')<span class="form-err">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-field">
                    <label for="contact_address">ঠিকানা</label>
                    <input type="text" id="contact_address" name="contact_address" value="{{ $v('contact_address', 'contact.address') }}">
                    @error('contact_address')<span class="form-err">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label for="footer_note">ফুটার নোট</label>
                    <input type="text" id="footer_note" name="footer_note" value="{{ $v('footer_note', 'footer.note') }}">
                    @error('footer_note')<span class="form-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">সেটিংস সংরক্ষণ করুন</button>
                <a href="{{ route('home') }}" target="_blank" class="btn btn--ghost">হোমপেজ দেখুন</a>
            </div>
        </form>
    </div>

    <aside class="stack">
        <div class="card">
            <div class="card__head"><h3>সাবস্ক্রিপশন</h3></div>
            @if ($account)
                <div class="sub-card">
                    <span class="plan__tag">{{ optional($account->plan)->name ?? 'কোনো প্ল্যান নেই' }}</span>
                    <div class="sub-card__price">
                        {{ optional($account->plan)->priceLabel() ?? '—' }}
                        <span>/ {{ optional($account->plan)->interval }}</span>
                    </div>
                    <dl class="deflist">
                        <dt>অ্যাকাউন্ট</dt><dd>{{ $account->name }}</dd>
                        <dt>অবস্থা</dt><dd>{{ $account->status === 'active' ? 'সক্রিয়' : $account->status }}</dd>
                        <dt>ফ্ল্যাট সীমা</dt><dd>{{ optional($account->plan)->flatLimitLabel() ?? '—' }}</dd>
                    </dl>
                    @php
                        $limit = optional($account->plan)->flat_limit;
                        $pct = $limit ? min(100, round($flatsUsed / max($limit, 1) * 100)) : 30;
                    @endphp
                    <div class="usage">
                        <div class="usage__bar"><span style="width: {{ $pct }}%"></span></div>
                        <span class="usage__text">
                            @bn($flatsUsed) / {{ $limit ? \App\Support\Num::bn($limit) : 'আনলিমিটেড' }} ফ্ল্যাট ব্যবহৃত
                        </span>
                    </div>
                </div>
                <a href="#" class="btn btn--ghost" style="margin-top:14px">প্ল্যান পরিবর্তন করুন</a>
            @else
                <p style="color:var(--ink-soft);font-size:.88rem">এই ইউজার কোনো অ্যাকাউন্টের সাথে যুক্ত নয়।</p>
            @endif
        </div>

        <div class="card">
            <div class="card__head"><h3>দ্রুত লিংক</h3></div>
            <div class="stack" style="gap:8px">
                <a href="{{ route('admin.slides.index') }}" class="quick-link">হোমপেজ স্লাইড ব্যবস্থাপনা</a>
                <a href="{{ route('admin.dashboard') }}" class="quick-link">ড্যাশবোর্ডে ফিরুন</a>
                <a href="{{ route('home') }}" target="_blank" class="quick-link">লাইভ হোমপেজ</a>
            </div>
        </div>
    </aside>
</div>
@endsection
