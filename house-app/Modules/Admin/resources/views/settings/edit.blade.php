@extends('admin::layouts.admin')

@section('title', 'সাইট সেটিংস')

@section('content')
@php
    $v = fn (string $key, string $settingKey) => old($key, $settings[$settingKey] ?? '');
    $checked = fn (string $key, string $settingKey) => old($key, ($settings[$settingKey] ?? '0') === '1' ? '1' : '') ? 'checked' : '';
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT')

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">ব্র্যান্ড</div>
                <div class="card-body">
                    <label for="site_name" class="form-label">সাইটের নাম</label>
                    <input type="text" id="site_name" name="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ $v('site_name', 'site.name') }}" required>
                    @error('site_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">হোমপেজ হিরো</div>
                <div class="card-body d-flex flex-column gap-3">
                    <div>
                        <label for="hero_eyebrow" class="form-label">উপরের ছোট লেখা (eyebrow)</label>
                        <input type="text" id="hero_eyebrow" name="hero_eyebrow" class="form-control @error('hero_eyebrow') is-invalid @enderror" value="{{ $v('hero_eyebrow', 'hero.eyebrow') }}">
                        @error('hero_eyebrow')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label for="hero_heading" class="form-label">প্রধান শিরোনাম</label>
                        <textarea id="hero_heading" name="hero_heading" rows="2" class="form-control @error('hero_heading') is-invalid @enderror" required>{{ $v('hero_heading', 'hero.heading') }}</textarea>
                        @error('hero_heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label for="hero_subheading" class="form-label">উপ-শিরোনাম</label>
                        <textarea id="hero_subheading" name="hero_subheading" rows="3" class="form-control @error('hero_subheading') is-invalid @enderror" required>{{ $v('hero_subheading', 'hero.subheading') }}</textarea>
                        @error('hero_subheading')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="hero_cta_primary" class="form-label">প্রধান বাটন</label>
                            <input type="text" id="hero_cta_primary" name="hero_cta_primary" class="form-control @error('hero_cta_primary') is-invalid @enderror" value="{{ $v('hero_cta_primary', 'hero.cta_primary_label') }}" required>
                            @error('hero_cta_primary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="hero_cta_secondary" class="form-label">দ্বিতীয় বাটন</label>
                            <input type="text" id="hero_cta_secondary" name="hero_cta_secondary" class="form-control @error('hero_cta_secondary') is-invalid @enderror" value="{{ $v('hero_cta_secondary', 'hero.cta_secondary_label') }}">
                            @error('hero_cta_secondary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="hero_trust" class="form-label">নিচের আস্থার লাইন</label>
                        <input type="text" id="hero_trust" name="hero_trust" class="form-control @error('hero_trust') is-invalid @enderror" value="{{ $v('hero_trust', 'hero.trust_text') }}">
                        @error('hero_trust')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">স্লাইডার</span>
                    <a href="{{ route('admin.slides.index') }}" wire:navigate>স্লাইড সম্পাদনা →</a>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    <div class="form-check">
                        <input type="checkbox" id="slider_enabled" name="slider_enabled" value="1" class="form-check-input" {{ $checked('slider_enabled', 'slider.enabled') }}>
                        <label for="slider_enabled" class="form-check-label">হোমপেজে স্লাইডার দেখাও</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="slider_autoplay" name="slider_autoplay" value="1" class="form-check-input" {{ $checked('slider_autoplay', 'slider.autoplay') }}>
                        <label for="slider_autoplay" class="form-check-label">অটো-প্লে চালু রাখো</label>
                    </div>

                    <div style="max-width:240px">
                        <label for="slider_interval" class="form-label">স্লাইড বদলের ব্যবধান (মিলিসেকেন্ড)</label>
                        <input type="number" id="slider_interval" name="slider_interval" min="2000" max="20000" step="500"
                               class="form-control @error('slider_interval') is-invalid @enderror"
                               value="{{ old('slider_interval', $settings['slider.interval'] ?? 6000) }}" required>
                        @error('slider_interval')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">যোগাযোগ ও ফুটার</div>
                <div class="card-body d-flex flex-column gap-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="contact_email" class="form-label">ইমেইল</label>
                            <input type="email" id="contact_email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ $v('contact_email', 'contact.email') }}">
                            @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="contact_phone" class="form-label">ফোন</label>
                            <input type="text" id="contact_phone" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ $v('contact_phone', 'contact.phone') }}">
                            @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="contact_address" class="form-label">ঠিকানা</label>
                        <input type="text" id="contact_address" name="contact_address" class="form-control @error('contact_address') is-invalid @enderror" value="{{ $v('contact_address', 'contact.address') }}">
                        @error('contact_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label for="footer_note" class="form-label">ফুটার নোট</label>
                        <input type="text" id="footer_note" name="footer_note" class="form-control @error('footer_note') is-invalid @enderror" value="{{ $v('footer_note', 'footer.note') }}">
                        @error('footer_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">সেটিংস সংরক্ষণ করুন</button>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary">হোমপেজ দেখুন</a>
            </div>
        </form>
    </div>

    <aside class="col-lg-4 d-flex flex-column gap-3">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">সাবস্ক্রিপশন</div>
            <div class="card-body">
                @if ($account)
                    <span class="badge bg-primary-subtle text-primary-emphasis mb-2">{{ optional($account->plan)->name ?? 'কোনো প্ল্যান নেই' }}</span>
                    <div class="fs-4 fw-semibold">
                        {{ optional($account->plan)->priceLabel() ?? '—' }}
                        <span class="fs-6 text-muted fw-normal">/ {{ optional($account->plan)->interval }}</span>
                    </div>
                    <dl class="row small mt-3 mb-3">
                        <dt class="col-6 text-muted">অ্যাকাউন্ট</dt><dd class="col-6">{{ $account->name }}</dd>
                        <dt class="col-6 text-muted">অবস্থা</dt><dd class="col-6">{{ $account->status === 'active' ? 'সক্রিয়' : $account->status }}</dd>
                        <dt class="col-6 text-muted">ফ্ল্যাট সীমা</dt><dd class="col-6">{{ optional($account->plan)->flatLimitLabel() ?? '—' }}</dd>
                    </dl>
                    @php
                        $limit = optional($account->plan)->flat_limit;
                        $pct = $limit ? min(100, round($flatsUsed / max($limit, 1) * 100)) : 30;
                    @endphp
                    <div class="progress mb-1" style="height:6px">
                        <div class="progress-bar" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="small text-muted">
                        @bn($flatsUsed) / {{ $limit ? \App\Support\Num::bn($limit) : 'আনলিমিটেড' }} ফ্ল্যাট ব্যবহৃত
                    </div>
                    <a href="#" class="btn btn-outline-secondary btn-sm mt-3">প্ল্যান পরিবর্তন করুন</a>
                @else
                    <p class="text-muted small mb-0">এই ইউজার কোনো অ্যাকাউন্টের সাথে যুক্ত নয়।</p>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">দ্রুত লিংক</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.slides.index') }}" wire:navigate class="list-group-item list-group-item-action">হোমপেজ স্লাইড ব্যবস্থাপনা</a>
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="list-group-item list-group-item-action">ড্যাশবোর্ডে ফিরুন</a>
                <a href="{{ route('home') }}" target="_blank" class="list-group-item list-group-item-action">লাইভ হোমপেজ</a>
            </div>
        </div>
    </aside>
</div>
@endsection
