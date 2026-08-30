<div class="dropdown">
    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
        {{ app()->getLocale() === 'bn' ? 'বাংলা' : 'English' }}
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <form method="POST" action="{{ route('language.switch', 'bn') }}">
                @csrf
                <button type="submit" class="dropdown-item {{ app()->getLocale() === 'bn' ? 'active' : '' }}">বাংলা</button>
            </form>
        </li>
        <li>
            <form method="POST" action="{{ route('language.switch', 'en') }}">
                @csrf
                <button type="submit" class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}">English</button>
            </form>
        </li>
    </ul>
</div>
