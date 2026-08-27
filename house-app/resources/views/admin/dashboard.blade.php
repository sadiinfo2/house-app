@extends('layouts.admin')

@section('title', 'ড্যাশবোর্ড')
@section('month', $month)

@section('content')
@php
    $statusLabels = ['paid' => 'পরিশোধিত', 'due' => 'বাকি', 'partial' => 'আংশিক'];
@endphp

<div class="kpis">
    @foreach ($stats as $s)
        <div class="kpi is-{{ $s['tone'] }}">
            <div class="kpi__label">{{ $s['label'] }}</div>
            <div class="kpi__value num">{{ $s['value'] }}</div>
            <div class="kpi__sub">{{ $s['sub'] }}</div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card__head">
        <h3>মাসভিত্তিক আদায়</h3>
        <span style="font-size:.78rem;color:var(--ink-faint)">গত ৬ মাস</span>
    </div>
    <div class="bars" role="img" aria-label="গত ছয় মাসের মাসিক আদায়ের তুলনা">
        @foreach ($bars as $b)
            <div class="bar">
                <span class="bar__fill" data-h="{{ $b['h'] }}%"></span>
                <span class="bar__cap">{{ $b['m'] }}<b>{{ $b['v'] }}</b></span>
            </div>
        @endforeach
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card__head">
            <h3>সাম্প্রতিক আদায়</h3>
            <a href="#">সব দেখুন</a>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ফ্ল্যাট</th>
                        <th>ভাড়াটিয়া</th>
                        <th class="num">পরিমাণ</th>
                        <th>তারিখ</th>
                        <th>অবস্থা</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $p)
                        <tr>
                            <td class="t-flat">{{ $p['flat'] }}</td>
                            <td class="t-name">{{ $p['tenant'] }}</td>
                            <td class="num">{{ $p['amount'] }}</td>
                            <td>{{ $p['date'] }}</td>
                            <td><span class="pill pill--{{ $p['status'] }}">{{ $statusLabels[$p['status']] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card__head">
            <h3>বকেয়া তালিকা</h3>
            <span style="font-size:.78rem;color:var(--due-fg)">৳২৫,০০০</span>
        </div>
        <div class="due-list">
            @foreach ($dues as $d)
                <div class="due-row">
                    <div class="who">
                        <b>{{ $d['flat'] }} · {{ $d['tenant'] }}</b>
                        <span>{{ $d['note'] }}</span>
                    </div>
                    <span class="amt">{{ $d['amount'] }}</span>
                </div>
            @endforeach
            <a href="#" class="btn btn--ghost" style="margin-top:4px">সবাইকে রিমাইন্ডার SMS পাঠান</a>
        </div>
    </div>
</div>
@endsection
