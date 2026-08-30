@extends('marketing::layouts.marketing')

@section('content')
@php
    $sliderEnabled = ($settings['slider.enabled'] ?? '1') === '1' && $slides->isNotEmpty();
    $autoplay = ($settings['slider.autoplay'] ?? '1') === '1';
    $interval = (int) ($settings['slider.interval'] ?? 6000);
@endphp

<header class="hero section">
    <div class="wrap">
        <div class="hero__grid">
            <div>
                <p class="eyebrow">{{ $settings['hero.eyebrow'] ?? 'ডিজিটাল ভাড়ার খাতা' }}</p>
                <h1>{{ $settings['hero.heading'] }}</h1>
                <p class="lede">{{ $settings['hero.subheading'] }}</p>
                <div class="hero__cta">
                    <a href="{{ route('login') }}" class="btn btn--primary">{{ $settings['hero.cta_primary_label'] }}</a>
                    @if (!empty($settings['hero.cta_secondary_label']))
                        <a href="#showcase" class="btn btn--ghost">{{ $settings['hero.cta_secondary_label'] }}</a>
                    @endif
                </div>
                @if (!empty($settings['hero.trust_text']))
                    <p class="hero__trust">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $settings['hero.trust_text'] }}
                    </p>
                @endif
            </div>

            <div class="hero__showcase" id="showcase">
                @if ($sliderEnabled)
                    <div class="slider" data-slider @if ($autoplay) data-autoplay="{{ $interval }}" @endif>
                        <div class="slider__viewport">
                            <div class="slider__track">
                                @foreach ($slides as $slide)
                                    <div class="slide" role="group" aria-roledescription="স্লাইড" aria-label="{{ $loop->iteration }} / {{ $slides->count() }}">
                                        @include('marketing::partials.slide-card', ['slide' => $slide])
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($slides->count() > 1)
                            <button type="button" class="slider__arrow slider__arrow--prev" data-slider-prev aria-label="আগের স্লাইড">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <button type="button" class="slider__arrow slider__arrow--next" data-slider-next aria-label="পরের স্লাইড">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                            <div class="slider__dots" role="tablist" aria-label="স্লাইড নির্বাচন">
                                @foreach ($slides as $slide)
                                    <button type="button" class="slider__dot" data-slider-dot="{{ $loop->index }}" aria-label="স্লাইড {{ $loop->iteration }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @elseif ($slides->isNotEmpty())
                    @include('marketing::partials.slide-card', ['slide' => $slides->first()])
                @endif
            </div>
        </div>
    </div>
</header>

<section class="strip" style="padding-block: clamp(40px,6vw,64px)">
    <div class="wrap strip__grid">
        <div class="prob"><span class="prob__x" aria-hidden="true">!</span><p>কে কত মাস ভাড়া বাকি রেখেছে, মাস শেষে আর মনে থাকে না।</p></div>
        <div class="prob"><span class="prob__x" aria-hidden="true">!</span><p>প্রতি মাসে হাতে রশিদ লেখা আর হিসাব মেলানো লম্বা ঝামেলা।</p></div>
        <div class="prob"><span class="prob__x" aria-hidden="true">!</span><p>গ্যাস–বিদ্যুৎ–পানির বিল ফ্ল্যাট অনুযায়ী ভাগ করা কঠিন।</p></div>
    </div>
</section>

<section class="section" id="feat">
    <div class="wrap">
        <div class="feat__head reveal">
            <p class="eyebrow">যা যা সামলাবে</p>
            <h2>একটা বাড়ির পুরো হিসাব, তলায় তলায় সাজানো।</h2>
        </div>
        <div class="floors">
            @foreach ([
                ['no' => '০১', 'title' => 'ভাড়া আদায় ট্র্যাকিং', 'desc' => 'মাস অনুযায়ী কে ভাড়া দিয়েছে, কে বাকি রেখেছে, কত অ্যাডভান্স জমা আছে — এক নজরে।'],
                ['no' => '০২', 'title' => 'ভাড়াটিয়ার প্রোফাইল', 'desc' => 'চুক্তির মেয়াদ, জামানত, ফোন নম্বর, ওঠা ও বাসা ছাড়ার তারিখ — সব এক ফাইলে।'],
                ['no' => '০৩', 'title' => 'ইউটিলিটি বিল ভাগাভাগি', 'desc' => 'গ্যাস, বিদ্যুৎ ও পানির বিল মিটার রিডিং থেকে ফ্ল্যাটভিত্তিক ভাগ হয়ে যায়।'],
                ['no' => '০৪', 'title' => 'ডিজিটাল রশিদ', 'desc' => 'এক ক্লিকে রশিদ তৈরি, সরাসরি SMS বা হোয়াটসঅ্যাপে ভাড়াটিয়াকে পাঠিয়ে দিন।'],
                ['no' => '০৫', 'title' => 'একাধিক বাড়ি একসাথে', 'desc' => 'আলাদা আলাদা বাড়ি ও তলা, সব একই ড্যাশবোর্ড থেকে সামলান।'],
                ['no' => '০৬', 'title' => 'মাসিক রিপোর্ট', 'desc' => 'আয়, বকেয়া ও খরচের হিসাব মাস শেষে নিজে থেকেই তৈরি হয়ে যায়।'],
            ] as $f)
                <article class="floor reveal">
                    <div class="floor__no">{{ $f['no'] }}</div>
                    <div class="floor__body">
                        <h3>{{ $f['title'] }}</h3>
                        <p>{{ $f['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="how section" id="how">
    <div class="wrap">
        <div class="reveal">
            <p class="eyebrow">তিন ধাপে শুরু</p>
            <h2>প্রথম দিনেই পুরো বাড়ি অ্যাপে।</h2>
        </div>
        <div class="steps">
            <div class="step reveal">
                <span class="step__n">১</span>
                <h3>বাড়ি ও ফ্ল্যাট যোগ করুন</h3>
                <p>তলা অনুযায়ী ফ্ল্যাট সাজিয়ে নিন, প্রতিটির ভাড়ার অঙ্ক বসান।</p>
            </div>
            <div class="step reveal">
                <span class="step__n">২</span>
                <h3>ভাড়াটিয়া বসান</h3>
                <p>নাম, ফোন, চুক্তির তারিখ আর জামানতের তথ্য একবার দিয়ে দিন।</p>
            </div>
            <div class="step reveal">
                <span class="step__n">৩</span>
                <h3>প্রতি মাসে টিক দিন</h3>
                <p>আদায় হলে টিক, রশিদ চলে যাবে — বকেয়ার হিসাব নিজেই থাকবে।</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap chart__wrap">
        <div class="bars" role="img" aria-label="মার্চ থেকে আগস্ট পর্যন্ত মাসিক আদায় ৳৩২,০০০ থেকে বেড়ে ৳৪৪,০০০">
            <div class="bar"><span class="bar__fill" data-h="58%"></span><span class="bar__cap">মার্চ<b>৩২ক</b></span></div>
            <div class="bar"><span class="bar__fill" data-h="66%"></span><span class="bar__cap">এপ্রিল<b>৩৫ক</b></span></div>
            <div class="bar"><span class="bar__fill" data-h="63%"></span><span class="bar__cap">মে<b>৩৪ক</b></span></div>
            <div class="bar"><span class="bar__fill" data-h="78%"></span><span class="bar__cap">জুন<b>৩৮ক</b></span></div>
            <div class="bar"><span class="bar__fill" data-h="90%"></span><span class="bar__cap">জুলাই<b>৪১ক</b></span></div>
            <div class="bar"><span class="bar__fill" data-h="100%"></span><span class="bar__cap">আগস্ট<b>৪৪ক</b></span></div>
        </div>
        <div class="reveal">
            <p class="eyebrow">সময় বাঁচে</p>
            <h2>প্রতি মাসের হিসাব তিন মিনিটে।</h2>
            <p class="lede" style="font-size:var(--step-0)">খাতা খুলে খুঁজতে হয় না — কোন ফ্ল্যাটে কত বকেয়া, কোন মাসে কত আদায়, সব তৈরি থাকে।</p>
            <div class="chips">
                <span class="chip"><b>৳২.২ লাখ+</b> মাসিক আদায় ট্র্যাক</span>
                <span class="chip"><b>৯৪%</b> ভাড়া সময়মতো</span>
                <span class="chip"><b>৩ মিনিটে</b> মাস ক্লোজ</span>
            </div>
        </div>
    </div>
</section>

<section class="section" id="price" style="background:var(--surface); border-block:1px solid var(--rule-soft)">
    <div class="wrap">
        <div class="reveal">
            <p class="eyebrow">দাম</p>
            <h2>ছোট বাড়ির জন্য ফ্রি। বড় বাড়ির জন্যও সস্তা।</h2>
        </div>
        <div class="price__grid">
            @foreach ($plans as $plan)
                <div class="plan reveal {{ $plan->is_featured ? 'plan--pro' : '' }}">
                    <div>
                        <span class="plan__tag">{{ $plan->name }}</span>
                        <div class="plan__name">{{ $plan->flatLimitLabel() }}</div>
                    </div>
                    <div class="plan__price">{{ $plan->priceLabel() }} <span>/ {{ $plan->interval }}</span></div>
                    <ul>
                        @foreach ($plan->featureList() as $feature)
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('login') }}" class="btn {{ $plan->is_featured ? 'btn--primary' : 'btn--ghost' }}">
                        {{ $plan->price === 0 ? 'ফ্রি শুরু করুন' : $plan->name . ' নিন' }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="faq section" id="faq">
    <div class="wrap">
        <div class="reveal">
            <p class="eyebrow">সাধারণ প্রশ্ন</p>
            <h2>শুরুর আগে যা জানা দরকার।</h2>
        </div>
        <div class="faq__list">
            <details>
                <summary>ইন্টারনেট ছাড়া চলবে?</summary>
                <p>মোবাইলে অফলাইনেও এন্ট্রি করা যায়। কানেকশন পেলে তথ্য নিজে থেকেই সিঙ্ক হয়ে যায়।</p>
            </details>
            <details>
                <summary>ভাড়াটিয়াকে কি অ্যাপ নামাতে হবে?</summary>
                <p>না। রশিদ যায় সাধারণ SMS বা হোয়াটসঅ্যাপে — লিংকে চাপ দিলেই রশিদ খুলে দেখা যায়।</p>
            </details>
            <details>
                <summary>পুরনো খাতার হিসাব তোলা যাবে?</summary>
                <p>হ্যাঁ। প্রতিটি ফ্ল্যাটের আগের বকেয়া ও জমা অ্যাডভান্স শুরুতেই বসিয়ে নেওয়া যায়।</p>
            </details>
        </div>
    </div>
</section>

<section class="final section">
    <div class="wrap">
        <p class="eyebrow">এখনই শুরু</p>
        <h2>এই মাসের ভাড়ার হিসাব ভাড়াখাতা দিয়ে তুলুন।</h2>
        <a href="{{ route('login') }}" class="btn btn--primary btn--lg">{{ $settings['hero.cta_primary_label'] }}</a>
        <p class="note">ক্রেডিট কার্ড লাগবে না · ২ মিনিটে সেটআপ</p>
    </div>
</section>
@endsection
