<a href="{{ route('admin.dashboard') }}" wire:navigate class="d-flex align-items-center gap-2 text-white text-decoration-none mb-3">
    <span class="fw-bold fs-5">Cube PMS</span>
</a>

<nav class="nav flex-column gap-1">
    @foreach ($nav as $index => $item)
        @if (isset($item['children']))
            @continue(! collect($item['children'])->contains(fn ($child) => Route::has($child['route'])))
            @php $open = $isActive($item['match']); @endphp
            <button class="nav-link btn text-start d-flex justify-content-between align-items-center border-0 {{ $open ? 'active' : '' }}"
                    type="button" data-bs-toggle="collapse" data-bs-target="#navGroup{{ $index }}"
                    aria-expanded="{{ $open ? 'true' : 'false' }}">
                <span>{{ $item['label'] }}</span>
                <span>▾</span>
            </button>
            <div class="collapse {{ $open ? 'show' : '' }} ps-3" id="navGroup{{ $index }}">
                @foreach ($item['children'] as $child)
                    @continue(! Route::has($child['route']))
                    <a href="{{ route($child['route']) }}" wire:navigate class="nav-link {{ $isActive($child['match']) ? 'active' : '' }}">
                        {{ $child['label'] }}
                    </a>
                @endforeach
            </div>
        @elseif (Route::has($item['route']))
            <a href="{{ route($item['route']) }}" wire:navigate class="nav-link {{ $isActive($item['match']) ? 'active' : '' }}">
                {{ $item['label'] }}
            </a>
        @endif
    @endforeach
</nav>
