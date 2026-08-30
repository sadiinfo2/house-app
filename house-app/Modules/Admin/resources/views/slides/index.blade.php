@extends('admin::layouts.admin')

@section('title', 'হোমপেজ স্লাইডার')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">স্লাইড তালিকা ({{ \App\Support\Num::bn($slides->count()) }})</span>
        <a href="{{ route('admin.slides.create') }}" wire:navigate class="btn btn-primary btn-sm">+ নতুন স্লাইড</a>
    </div>

    @if ($slides->isEmpty())
        <div class="card-body text-muted">এখনও কোনো স্লাইড নেই। নতুন স্লাইড যোগ করুন — না থাকলে হোমপেজে হিরো কার্ড দেখাবে না।</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ক্রম</th>
                        <th>শিরোনাম</th>
                        <th>অবস্থা</th>
                        <th class="text-end">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($slides as $slide)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span>@bn($slide->position)</span>
                                    <span class="btn-group btn-group-sm">
                                        @unless ($loop->first)
                                            <form method="POST" action="{{ route('admin.slides.move', [$slide, 'up']) }}">@csrf
                                                <button type="submit" class="btn btn-outline-secondary" aria-label="উপরে">▲</button>
                                            </form>
                                        @endunless
                                        @unless ($loop->last)
                                            <form method="POST" action="{{ route('admin.slides.move', [$slide, 'down']) }}">@csrf
                                                <button type="submit" class="btn btn-outline-secondary" aria-label="নিচে">▼</button>
                                            </form>
                                        @endunless
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $slide->title }}</div>
                                @if ($slide->eyebrow)<div class="text-muted small">{{ $slide->eyebrow }}</div>@endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.slides.toggle', $slide) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $slide->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $slide->is_active ? 'সক্রিয়' : 'বন্ধ' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.slides.edit', $slide) }}" wire:navigate class="btn btn-sm btn-outline-primary">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}"
                                      class="d-inline" onsubmit="return confirm('এই স্লাইডটি মুছে ফেলবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<p class="text-muted small mt-3">
    টিপ: প্রতিটি লাইনে <code>ফ্ল্যাট · ভাড়াটিয়া · ৳পরিমাণ · অবস্থা</code> লিখলে খতিয়ানের মতো সারি দেখাবে।
    "অবস্থা" হিসেবে <code>পরিশোধিত</code> / <code>বাকি</code> / <code>আংশিক</code> লিখুন।
</p>
@endsection
