@extends('layouts.admin')

@section('title', $mode === 'create' ? 'নতুন স্লাইড' : 'স্লাইড সম্পাদনা')

@section('content')
@php
    $action = $mode === 'create' ? route('admin.slides.store') : route('admin.slides.update', $slide);
@endphp

<div class="settings-grid">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="stack">
        @csrf
        @if ($mode === 'edit') @method('PUT') @endif

        <div class="card">
            <div class="card__head"><h3>লেখা</h3></div>

            <div class="form-field">
                <label for="eyebrow">উপরের ছোট লেখা / ঠিকানা</label>
                <input type="text" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}" placeholder="যেমন: বাড়ি ১২/বি · ধানমন্ডি">
                @error('eyebrow')<span class="form-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-field">
                <label for="title">শিরোনাম <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $slide->title) }}" required>
                @error('title')<span class="form-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-field">
                <label for="body">বিবরণ (ঐচ্ছিক)</label>
                <textarea id="body" name="body" rows="3">{{ old('body', $slide->body) }}</textarea>
                @error('body')<span class="form-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-field">
                <label for="bullets">লাইন / সারি — প্রতি লাইনে একটি</label>
                <textarea id="bullets" name="bullets" rows="5" placeholder="এ–১ · রহিম উদ্দিন · ৳১২,০০০ · পরিশোধিত">{{ old('bullets', $slide->bullets) }}</textarea>
                <span class="form-hint">প্রতি লাইনে <code>·</code> দিয়ে ভাগ করলে খতিয়ানের সারি হবে (ফ্ল্যাট · নাম · টাকা · অবস্থা)। সাধারণ লাইন হলে টিক-চিহ্নসহ বুলেট দেখাবে।</span>
                @error('bullets')<span class="form-err">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label for="cta_label">বাটনের লেখা (ঐচ্ছিক)</label>
                    <input type="text" id="cta_label" name="cta_label" value="{{ old('cta_label', $slide->cta_label) }}">
                    @error('cta_label')<span class="form-err">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label for="cta_url">বাটনের লিংক</label>
                    <input type="text" id="cta_url" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" placeholder="#">
                    @error('cta_url')<span class="form-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card__head"><h3>সিল ও ছবি</h3></div>

            <label class="form-check">
                <input type="checkbox" name="show_stamp" value="1" {{ old('show_stamp', $slide->show_stamp) ? 'checked' : '' }}>
                কোণায় রাবার-স্ট্যাম্প দেখাও
            </label>
            <div class="form-field">
                <label for="stamp_text">স্ট্যাম্পের লেখা</label>
                <input type="text" id="stamp_text" name="stamp_text" value="{{ old('stamp_text', $slide->stamp_text) }}" placeholder="হিসাব মিলেছে | ০৩·০৮·২৬">
                <span class="form-hint">প্রথম অংশ বড় করে, <code>|</code> বা নতুন লাইনের পরের অংশ ছোট করে দেখাবে।</span>
                @error('stamp_text')<span class="form-err">{{ $message }}</span>@enderror
            </div>

            @if ($slide->imageUrl())
                <div class="current-image">
                    <img src="{{ $slide->imageUrl() }}" alt="বর্তমান ছবি">
                    <label class="form-check"><input type="checkbox" name="remove_image" value="1"> ছবি সরিয়ে ফেলো</label>
                </div>
            @endif

            <div class="form-field">
                <label for="image">ছবি আপলোড (ঐচ্ছিক, সর্বোচ্চ ২MB)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <span class="form-hint">ছবি দিলে কার্ডের ওপরে ছবি বসবে; না দিলে ব্র্যান্ড-স্টাইল টেক্সট কার্ড দেখাবে।</span>
                @error('image')<span class="form-err">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="card">
            <div class="card__head"><h3>প্রকাশ</h3></div>
            <div class="form-row">
                <div class="form-field" style="max-width:140px">
                    <label for="position">ক্রম</label>
                    <input type="number" id="position" name="position" min="0" max="999" value="{{ old('position', $slide->position) }}">
                    @error('position')<span class="form-err">{{ $message }}</span>@enderror
                </div>
                <label class="form-check" style="align-self:end;padding-bottom:10px">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}>
                    সক্রিয় (হোমপেজে দেখাও)
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">{{ $mode === 'create' ? 'স্লাইড যোগ করুন' : 'পরিবর্তন সংরক্ষণ' }}</button>
            <a href="{{ route('admin.slides.index') }}" class="btn btn--ghost">বাতিল</a>
        </div>
    </form>

    <aside class="stack">
        <div class="card">
            <div class="card__head"><h3>প্রিভিউ ধারণা</h3></div>
            <p style="font-size:.84rem;color:var(--ink-soft)">
                হোমপেজের হিরো অংশে এই কার্ডটি স্লাইডারে দেখাবে। সংরক্ষণের পর
                <a href="{{ route('home') }}" target="_blank" style="color:var(--brand)">হোমপেজ</a> খুলে দেখে নিন।
            </p>
        </div>
    </aside>
</div>
@endsection
