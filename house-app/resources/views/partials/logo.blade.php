@php($invert = $invert ?? false)
<span class="brand {{ $invert ? 'brand--invert' : '' }}">
    <span class="brand__mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round">
            <path d="M16 3.2 4 10.1v11.8L16 28.8l12-6.9V10.1L16 3.2Z"/>
            <path d="M16 15.5 4 10.1M16 15.5l12-5.4M16 15.5v13.3"/>
        </svg>
    </span>
    <span>ভাড়াখাতা</span>
</span>
