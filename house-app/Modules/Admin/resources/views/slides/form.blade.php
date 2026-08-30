@extends('admin::layouts.admin')

@section('title', $mode === 'create' ? 'নতুন স্লাইড' : 'স্লাইড সম্পাদনা')

@section('content')
@php
    $action = $mode === 'create' ? route('admin.slides.store') : route('admin.slides.update', $slide);
@endphp

<div class="row g-4">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="col-lg-8 d-flex flex-column gap-3">
        @csrf
        @if ($mode === 'edit') @method('PUT') @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">লেখা</div>
            <div class="card-body d-flex flex-column gap-3">
                <div>
                    <label for="eyebrow" class="form-label">উপরের ছোট লেখা / ঠিকানা</label>
                    <input type="text" id="eyebrow" name="eyebrow" class="form-control @error('eyebrow') is-invalid @enderror" value="{{ old('eyebrow', $slide->eyebrow) }}" placeholder="যেমন: বাড়ি ১২/বি · ধানমন্ডি">
                    @error('eyebrow')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="title" class="form-label">শিরোনাম <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $slide->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="body" class="form-label">বিবরণ (ঐচ্ছিক)</label>
                    <textarea id="body" name="body" rows="3" class="form-control @error('body') is-invalid @enderror">{{ old('body', $slide->body) }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="bullets" class="form-label">লাইন / সারি — প্রতি লাইনে একটি</label>
                    <textarea id="bullets" name="bullets" rows="5" class="form-control @error('bullets') is-invalid @enderror" placeholder="এ–১ · রহিম উদ্দিন · ৳১২,০০০ · পরিশোধিত">{{ old('bullets', $slide->bullets) }}</textarea>
                    <div class="form-text">প্রতি লাইনে <code>·</code> দিয়ে ভাগ করলে খতিয়ানের সারি হবে (ফ্ল্যাট · নাম · টাকা · অবস্থা)। সাধারণ লাইন হলে টিক-চিহ্নসহ বুলেট দেখাবে।</div>
                    @error('bullets')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="cta_label" class="form-label">বাটনের লেখা (ঐচ্ছিক)</label>
                        <input type="text" id="cta_label" name="cta_label" class="form-control @error('cta_label') is-invalid @enderror" value="{{ old('cta_label', $slide->cta_label) }}">
                        @error('cta_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="cta_url" class="form-label">বাটনের লিংক</label>
                        <input type="text" id="cta_url" name="cta_url" class="form-control @error('cta_url') is-invalid @enderror" value="{{ old('cta_url', $slide->cta_url) }}" placeholder="#">
                        @error('cta_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">সিল ও ছবি</div>
            <div class="card-body d-flex flex-column gap-3">
                <div class="form-check">
                    <input type="checkbox" id="show_stamp" name="show_stamp" value="1" class="form-check-input" {{ old('show_stamp', $slide->show_stamp) ? 'checked' : '' }}>
                    <label for="show_stamp" class="form-check-label">কোণায় রাবার-স্ট্যাম্প দেখাও</label>
                </div>
                <div>
                    <label for="stamp_text" class="form-label">স্ট্যাম্পের লেখা</label>
                    <input type="text" id="stamp_text" name="stamp_text" class="form-control @error('stamp_text') is-invalid @enderror" value="{{ old('stamp_text', $slide->stamp_text) }}" placeholder="হিসাব মিলেছে | ০৩·০৮·২৬">
                    <div class="form-text">প্রথম অংশ বড় করে, <code>|</code> বা নতুন লাইনের পরের অংশ ছোট করে দেখাবে।</div>
                    @error('stamp_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @if ($slide->imageUrl())
                    <div>
                        <img src="{{ $slide->imageUrl() }}" alt="বর্তমান ছবি" class="img-thumbnail mb-2" style="max-width:220px">
                        <div class="form-check">
                            <input type="checkbox" id="remove_image" name="remove_image" value="1" class="form-check-input">
                            <label for="remove_image" class="form-check-label">ছবি সরিয়ে ফেলো</label>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="image" class="form-label">ছবি আপলোড (ঐচ্ছিক, সর্বোচ্চ ২MB)</label>
                    <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">ছবি দিলে কার্ডের ওপরে ছবি বসবে; না দিলে ব্র্যান্ড-স্টাইল টেক্সট কার্ড দেখাবে।</div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">প্রকাশ</div>
            <div class="card-body d-flex align-items-end gap-4">
                <div style="max-width:140px">
                    <label for="position" class="form-label">ক্রম</label>
                    <input type="number" id="position" name="position" min="0" max="999" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $slide->position) }}">
                    @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check pb-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">সক্রিয় (হোমপেজে দেখাও)</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">{{ $mode === 'create' ? 'স্লাইড যোগ করুন' : 'পরিবর্তন সংরক্ষণ' }}</button>
            <a href="{{ route('admin.slides.index') }}" wire:navigate class="btn btn-outline-secondary">বাতিল</a>
        </div>
    </form>

    <aside class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">প্রিভিউ ধারণা</div>
            <div class="card-body small text-muted">
                হোমপেজের হিরো অংশে এই কার্ডটি স্লাইডারে দেখাবে। সংরক্ষণের পর
                <a href="{{ route('home') }}" target="_blank">হোমপেজ</a> খুলে দেখে নিন।
            </div>
        </div>
    </aside>
</div>
@endsection
