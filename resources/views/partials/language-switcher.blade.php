@php
    $currentLocale = app()->getLocale();
    $locales = config('locales.supported', ['en', 'sw']);
    $labels = config('locales.labels', ['en' => 'English', 'sw' => 'Kiswahili']);
@endphp

<div class="language-switcher" role="group" aria-label="{{ __('common.language') }}">
    @foreach($locales as $loc)
        <a href="{{ route('locale.switch', $loc) }}"
           class="lang-btn {{ $currentLocale === $loc ? 'active' : '' }}"
           title="{{ $labels[$loc] ?? $loc }}"
           aria-label="{{ $labels[$loc] ?? $loc }}"
           aria-current="{{ $currentLocale === $loc ? 'true' : 'false' }}">
            @if($loc === 'sw')
                <svg class="lang-flag" viewBox="0 0 900 600" aria-hidden="true">
                    <rect width="900" height="600" fill="#1EB53A"/>
                    <polygon points="0,600 900,0 900,600" fill="#00A3DD"/>
                    <polygon points="0,600 900,0 900,150 225,600" fill="#FCD116"/>
                    <polygon points="0,600 900,0 900,90 135,600" fill="#000000"/>
                    <polygon points="0,510 765,0 900,0 0,600" fill="#FCD116"/>
                    <polygon points="0,450 675,0 765,0 0,510" fill="#1EB53A"/>
                </svg>
            @else
                <svg class="lang-flag" viewBox="0 0 60 40" aria-hidden="true">
                    <rect width="60" height="40" fill="#012169"/>
                    <path d="M0,0 L60,40 M60,0 L0,40" stroke="#fff" stroke-width="8"/>
                    <path d="M0,0 L60,40 M60,0 L0,40" stroke="#C8102E" stroke-width="4"/>
                    <path d="M30,0 V40 M0,20 H60" stroke="#fff" stroke-width="12"/>
                    <path d="M30,0 V40 M0,20 H60" stroke="#C8102E" stroke-width="6"/>
                </svg>
            @endif
        </a>
    @endforeach
</div>

<style>
    .language-switcher {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        background: #f9fafb;
    }
    .language-switcher .lang-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 28px;
        padding: 0;
        border-radius: 999px;
        border: 2px solid transparent;
        background: transparent;
        text-decoration: none;
        overflow: hidden;
        transition: all 0.2s;
    }
    .language-switcher .lang-flag {
        width: 28px;
        height: 18px;
        border-radius: 3px;
        display: block;
        box-shadow: 0 0 0 1px rgba(0,0,0,0.08);
    }
    .language-switcher .lang-btn:hover {
        background: #fff;
        text-decoration: none;
    }
    .language-switcher .lang-btn.active {
        background: #fff;
        border-color: rgb(0, 143, 245);
        box-shadow: 0 1px 4px rgba(0, 143, 245, 0.18);
    }
</style>
