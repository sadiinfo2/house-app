@extends('layouts.admin')

@section('title', 'হোমপেজ স্লাইডার')

@section('content')
<div class="card">
    <div class="card__head">
        <h3>স্লাইড তালিকা ({{ \App\Support\Num::bn($slides->count()) }})</h3>
        <a href="{{ route('admin.slides.create') }}" class="btn btn--primary" style="padding:8px 16px">+ নতুন স্লাইড</a>
    </div>

    @if ($slides->isEmpty())
        <p style="color:var(--ink-soft);font-size:.9rem">এখনও কোনো স্লাইড নেই। নতুন স্লাইড যোগ করুন — না থাকলে হোমপেজে হিরো কার্ড দেখাবে না।</p>
    @else
        <div class="table-scroll">
            <table class="data-table slides-table">
                <thead>
                    <tr>
                        <th>ক্রম</th>
                        <th>শিরোনাম</th>
                        <th>অবস্থা</th>
                        <th class="ta-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($slides as $slide)
                        <tr>
                            <td>
                                <div class="move-cell">
                                    <span class="num">@bn($slide->position)</span>
                                    <span class="move-btns">
                                        @unless ($loop->first)
                                            <form method="POST" action="{{ route('admin.slides.move', [$slide, 'up']) }}">@csrf
                                                <button type="submit" aria-label="উপরে">▲</button>
                                            </form>
                                        @endunless
                                        @unless ($loop->last)
                                            <form method="POST" action="{{ route('admin.slides.move', [$slide, 'down']) }}">@csrf
                                                <button type="submit" aria-label="নিচে">▼</button>
                                            </form>
                                        @endunless
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="t-flat">{{ $slide->title }}</div>
                                @if ($slide->eyebrow)<div class="t-name">{{ $slide->eyebrow }}</div>@endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.slides.toggle', $slide) }}">
                                    @csrf
                                    <button type="submit" class="pill pill--{{ $slide->is_active ? 'paid' : 'partial' }}" style="border:0;cursor:pointer">
                                        {{ $slide->is_active ? 'সক্রিয়' : 'বন্ধ' }}
                                    </button>
                                </form>
                            </td>
                            <td class="ta-right">
                                <a href="{{ route('admin.slides.edit', $slide) }}" class="linkbtn" style="color:var(--brand)">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}"
                                      style="display:inline" onsubmit="return confirm('এই স্লাইডটি মুছে ফেলবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="linkbtn">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<p style="font-size:.8rem;color:var(--ink-faint)">
    টিপ: প্রতিটি লাইনে <code>ফ্ল্যাট · ভাড়াটিয়া · ৳পরিমাণ · অবস্থা</code> লিখলে খতিয়ানের মতো সারি দেখাবে।
    “অবস্থা” হিসেবে <code>পরিশোধিত</code> / <code>বাকি</code> / <code>আংশিক</code> লিখুন।
</p>
@endsection
