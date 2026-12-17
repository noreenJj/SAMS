@php
    $currentLocale = app()->getLocale();
    $locales = config('locales.supported', ['en', 'sw']);
    $short = config('locales.short', ['en' => 'EN', 'sw' => 'SW']);
    $labels = config('locales.labels', ['en' => 'English', 'sw' => 'Kiswahili']);
@endphp

<div class="language-switcher d-inline-flex align-items-center gap-1" role="group" aria-label="{{ __('common.language') }}">
    @foreach($locales as $loc)
        <a href="{{ route('locale.switch', $loc) }}"
           class="lang-btn {{ $currentLocale === $loc ? 'active' : '' }}"
           title="{{ $labels[$loc] ?? $loc }}"
           aria-current="{{ $currentLocale === $loc ? 'true' : 'false' }}">
            {{ $short[$loc] ?? strtoupper($loc) }}
        </a>
    @endforeach
</div>

<style>
    .language-switcher .lang-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 32px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #6b7280;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .language-switcher .lang-btn:hover {
        border-color: #1e3a8a;
        color: #1e3a8a;
        text-decoration: none;
    }
    .language-switcher .lang-btn.active {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }
    /* Dark navbar support */
    .site-navbar--dark .language-switcher .lang-btn,
    .navbar-dark .language-switcher .lang-btn {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.2);
        color: rgba(255,255,255,0.8);
    }
    .site-navbar--dark .language-switcher .lang-btn:hover,
    .navbar-dark .language-switcher .lang-btn:hover {
        background: rgba(255,255,255,0.2);
        color: #fff;
    }
    .site-navbar--dark .language-switcher .lang-btn.active,
    .navbar-dark .language-switcher .lang-btn.active {
        background: #c9a227;
        border-color: #c9a227;
        color: #fff;
    }
</style>