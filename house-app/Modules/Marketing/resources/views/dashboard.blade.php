@extends('marketing::layouts.app')

@section('content')
@php
    $statusLabels = ['paid' => 'পরিশোধিত', 'due' => 'বাকি', 'partial' => 'আংশিক'];
@endphp

<div>
    <p class="eyebrow">আপনার ভাড়া</p>
    <h1 style="font-size:var(--step-3)">স্বাগতম, {{ $user->name }}</h1>
</div>

<div class="summary-grid">
    <div class="card">
        <div class="card__head"><h3>আপনার ফ্ল্যাট</h3></div>
        <dl class="deflist">
            <dt>বাড়ি</dt><dd>{{ $lease['building'] }}</dd>
            <dt>ফ্ল্যাট</dt><dd>{{ $lease['flat'] }}</dd>
            <dt>মাসিক ভাড়া</dt><dd class="num">{{ $lease['rent'] }}</dd>
            <dt>জামানত</dt><dd class="num">{{ $lease['deposit'] }}</dd>
            <dt>চুক্তি শুরু</dt><dd>{{ $lease['started_at'] }}</dd>
        </dl>
    </div>

    <div class="card">
        <div class="card__head">
            <h3>{{ $currentMonth['label'] }}</h3>
            <span class="pill pill--{{ $currentMonth['status'] }}">{{ $statusLabels[$currentMonth['status']] }}</span>
        </div>
        <div class="month-box">
            <div class="amount-row">
                <span>মোট প্রদেয়</span>
                <span class="big num">{{ $currentMonth['total'] }}</span>
            </div>
            <div class="breakdown">
                <span>বাসা ভাড়া</span><span class="num">{{ $currentMonth['rent'] }}</span>
                <span>ইউটিলিটি বিল</span><span class="num">{{ $currentMonth['utility'] }}</span>
            </div>

            @if ($currentMonth['status'] !== 'paid')
                <div class="callout callout--due">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v6l3 2"/></svg>
                    {{ $currentMonth['due_date'] }} তারিখের মধ্যে পরিশোধ করুন
                </div>
            @else
                <div class="callout callout--paid">এই মাসের ভাড়া পরিশোধিত</div>
            @endif

            <div class="cta-row">
                <button type="button" class="btn btn--primary">পরিশোধের তথ্য দিন</button>
                <button type="button" class="btn btn--ghost">রশিদ দেখুন</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card__head"><h3>আগস্টের ইউটিলিটি বিল</h3></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>খাত</th><th>রিডিং / ভিত্তি</th><th class="num">পরিমাণ</th></tr>
            </thead>
            <tbody>
                @foreach ($utilities as $u)
                    <tr>
                        <td class="t-flat">{{ $u['name'] }}</td>
                        <td class="t-name">{{ $u['reading'] }}</td>
                        <td class="num">{{ $u['amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card__head"><h3>পরিশোধের ইতিহাস</h3></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr><th>মাস</th><th class="num">পরিমাণ</th><th>পরিশোধ</th><th>মাধ্যম</th><th>অবস্থা</th></tr>
            </thead>
            <tbody>
                @foreach ($history as $h)
                    <tr>
                        <td class="t-flat">{{ $h['month'] }}</td>
                        <td class="num">{{ $h['amount'] }}</td>
                        <td>{{ $h['paid_on'] }}</td>
                        <td>{{ $h['method'] }}</td>
                        <td><span class="pill pill--{{ $h['status'] }}">{{ $statusLabels[$h['status']] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
