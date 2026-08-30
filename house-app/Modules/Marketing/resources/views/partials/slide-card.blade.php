{{-- expects: $slide (App\Models\Slide) --}}
@php
    $statusMap = ['পরিশোধিত' => 'paid', 'বাকি' => 'due', 'আংশিক' => 'partial', 'অগ্রিম' => 'paid'];
    $stampLines = $slide->stampLines();
@endphp
<article class="khata">
    @if ($slide->show_stamp && $stampLines)
        <div class="stamp" aria-hidden="true">
            <b>{{ $stampLines[0] }}</b>
            @if (isset($stampLines[1]))<span>{{ $stampLines[1] }}</span>@endif
        </div>
    @endif

    @if ($slide->imageUrl())
        <img class="khata__img" src="{{ $slide->imageUrl() }}" alt="{{ $slide->title }}">
    @endif

    <div class="khata__head">
        <span class="khata__month">{{ $slide->title }}</span>
        @if ($slide->eyebrow)
            <span class="khata__addr">{{ $slide->eyebrow }}</span>
        @endif
    </div>

    @if ($slide->body)
        <p class="khata__body">{{ $slide->body }}</p>
    @endif

    @if ($slide->bulletLines())
        <div class="khata__list">
            @foreach ($slide->bulletLines() as $line)
                @php $cells = array_map('trim', preg_split('/\s+·\s+/u', $line)); @endphp
                @if (count($cells) >= 3)
                    <div class="khata__row">
                        <span class="khata__flat">{{ $cells[0] }}</span>
                        <span class="khata__name">{{ $cells[1] }}</span>
                        <span class="num">{{ $cells[2] }}</span>
                        @if (isset($cells[3]))
                            <span class="pill pill--{{ $statusMap[$cells[3]] ?? 'paid' }}">{{ $cells[3] }}</span>
                        @endif
                    </div>
                @else
                    <div class="khata__row khata__row--plain">
                        <span class="khata__tick" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span>{{ $line }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    @if ($slide->cta_label)
        <div class="khata__cta">
            <a href="{{ $slide->cta_url ?: '#' }}" class="btn btn--ghost">{{ $slide->cta_label }}</a>
        </div>
    @endif
</article>
