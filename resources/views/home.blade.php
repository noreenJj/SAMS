<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TanTrade — Advertise Your Business | SAMS Trade Fair</title>

    <link rel="icon" href="{{ asset('images/nembo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #1e3a8a;
            --navy-dark: #172554;
            --navy-light: #3b82f6;
            --gold: #c9a227;
            --gold-light: #eab308;
            --gold-dark: #a88718;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            color: var(--gray-900);
            background: #fff;
            overflow-x: hidden;
        }

        /* ============ NAVBAR ============ */
        .site-navbar {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 14px 0;
            position: sticky; top: 0; z-index: 1000;
        }
        .site-navbar .brand-logo-img {
            height: 48px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
        }
        .site-navbar .nav-link {
            color: var(--gray-700);
            font-weight: 500;
            font-size: 14px;
            margin: 0 4px;
            padding: 8px 14px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .site-navbar .nav-link:hover {
            color: var(--navy);
            background: var(--gray-50);
        }
        .site-navbar .btn-login {
            background: var(--navy);
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            padding: 9px 22px;
            border-radius: 8px;
            border: none;
            transition: all 0.2s;
        }
        .site-navbar .btn-login:hover {
            background: var(--navy-light);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ============ HERO ============ */
        .hero {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 50%, var(--navy-light) 100%);
            color: #fff;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(201,162,39,0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(59,130,246,0.2) 0%, transparent 40%);
            pointer-events: none;
        }
        .hero .container { position: relative; z-index: 1; }
        .hero-eyebrow {
            display: inline-block;
            background: rgba(201,162,39,0.2);
            border: 1px solid rgba(201,162,39,0.4);
            color: var(--gold-light);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }
        .hero h1 {
            font-size: 52px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 18px;
        }
        .hero h1 .accent { color: var(--gold-light); }
        .hero p.lead {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 32px;
            max-width: 560px;
        }
        .hero .btn-primary-cta {
            background: var(--gold);
            color: #fff;
            font-weight: 700;
            padding: 15px 34px;
            border-radius: 10px;
            border: none;
            font-size: 16px;
            box-shadow: 0 10px 30px rgba(201,162,39,0.35);
            transition: all 0.2s;
        }
        .hero .btn-primary-cta:hover {
            background: var(--gold-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 14px 40px rgba(201,162,39,0.45);
        }
        .hero .btn-outline-cta {
            background: transparent;
            color: #fff;
            font-weight: 600;
            padding: 15px 34px;
            border: 2px solid rgba(255,255,255,0.4);
            border-radius: 10px;
            transition: all 0.2s;
        }
        .hero .btn-outline-cta:hover {
            background: rgba(255,255,255,0.1);
            border-color: #fff;
            color: #fff;
        }

        /* Hero preview card */
        .hero-preview {
            background: rgba(255,255,255,0.08);
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 24px;
            backdrop-filter: blur(10px);
        }
        .hero-preview .preview-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold-light);
            font-weight: 700;
            margin-bottom: 12px;
        }
        .hero-preview .preview-card {
            background: #fff;
            color: var(--gray-900);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .hero-preview .preview-image {
            height: 160px;
            background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-500);
            font-size: 40px;
            overflow: hidden;
        }
        .hero-preview .preview-image img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .hero-preview .preview-body { padding: 16px; }
        .hero-preview .preview-body h6 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--navy);
        }
        .hero-preview .preview-body p {
            font-size: 12px;
            color: var(--gray-500);
            margin: 0;
        }

        /* ============ STATS BAR ============ */
        .stats-bar {
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            padding: 40px 0;
        }
        .stat-item { text-align: center; }
        .stat-item .stat-value {
            font-size: 36px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1;
        }
        .stat-item .stat-label {
            font-size: 13px;
            color: var(--gray-500);
            margin-top: 6px;
            font-weight: 500;
        }
        .stat-divider {
            border-right: 1px solid var(--gray-200);
        }

        /* ============ SECTION HEADERS ============ */
        .section-eyebrow {
            font-size: 12px;
            color: var(--gold-dark);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .section-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
            color: var(--gray-900);
        }
        .section-subtitle {
            font-size: 16px;
            color: var(--gray-500);
            max-width: 640px;
            margin-bottom: 40px;
        }

        /* ============ AD CARDS ============ */
        .ad-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.25s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .ad-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(30,58,138,0.12);
            border-color: var(--navy-light);
        }
        .ad-card .ad-image {
            height: 180px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 42px;
            font-weight: 900;
            letter-spacing: 4px;
            position: relative;
            overflow: hidden;
        }
        .ad-card .ad-image img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .ad-card .ad-image .featured-badge {
            position: absolute;
            top: 12px; right: 12px;
            background: var(--gold);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            letter-spacing: 1px;
            z-index: 2;
        }
        .ad-card .ad-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .ad-card .ad-category {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold-dark);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .ad-card .ad-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 8px;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ad-card .ad-desc {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 16px;
            flex-grow: 1;
        }
        .ad-card .ad-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--gray-100);
            padding-top: 14px;
        }
        .ad-card .ad-link {
            color: var(--navy);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }
        .ad-card .ad-link:hover { color: var(--navy-light); }
        .ad-card .ad-region {
            font-size: 11px;
            color: var(--gray-500);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ============ WHY ADVERTISE ============ */
        .why-section {
            background: var(--gray-50);
            padding: 80px 0;
        }
        .why-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid var(--gray-200);
            height: 100%;
            transition: all 0.2s;
        }
        .why-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(30,58,138,0.08);
        }
        .why-card .why-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
            color: #fff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .why-card h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--gray-900);
        }
        .why-card p {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.6;
            margin: 0;
        }

        /* ============ PACKAGES ============ */
        .package-card {
            background: #fff;
            border: 2px solid var(--gray-200);
            border-radius: 20px;
            padding: 32px 28px;
            height: 100%;
            position: relative;
            transition: all 0.25s;
        }
        .package-card:hover {
            border-color: var(--navy-light);
            box-shadow: 0 20px 40px rgba(30,58,138,0.12);
            transform: translateY(-4px);
        }
        .package-card.featured-pkg {
            border-color: var(--gold);
            background: linear-gradient(135deg, #fff 0%, #fffbeb 100%);
            box-shadow: 0 10px 40px rgba(201,162,39,0.15);
        }
        .package-card .pkg-badge {
            position: absolute;
            top: -14px; left: 50%;
            transform: translateX(-50%);
            background: var(--gold);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 6px 18px;
            border-radius: 999px;
            letter-spacing: 1.5px;
            white-space: nowrap;
        }
        .package-card h4 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--gray-500);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .package-card .pkg-price {
            font-size: 42px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1;
            margin-bottom: 6px;
        }
        .package-card .pkg-price small {
            font-size: 14px;
            color: var(--gray-500);
            font-weight: 600;
        }
        .package-card .pkg-duration {
            font-size: 13px;
            color: var(--gray-500);
            margin-bottom: 24px;
            font-weight: 500;
        }
        .package-card ul {
            list-style: none;
            padding: 0;
            margin: 0 0 28px 0;
        }
        .package-card ul li {
            font-size: 14px;
            color: var(--gray-700);
            padding: 8px 0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .package-card ul li i {
            color: var(--gold);
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .package-card .pkg-cta {
            display: block;
            width: 100%;
            background: var(--navy);
            color: #fff;
            padding: 13px;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
        }
        .package-card .pkg-cta:hover {
            background: var(--navy-light);
            color: #fff;
        }
        .package-card.featured-pkg .pkg-cta {
            background: var(--gold);
        }
        .package-card.featured-pkg .pkg-cta:hover {
            background: var(--gold-dark);
        }

        /* ============ FINAL CTA ============ */
        .final-cta {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 50%, var(--navy-light) 100%);
            color: #fff;
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .final-cta::before {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(circle at 50% 50%, rgba(201,162,39,0.15) 0%, transparent 60%);
            pointer-events: none;
        }
        .final-cta .container { position: relative; z-index: 1; }
        .final-cta h2 {
            font-size: 40px;
            font-weight: 900;
            margin-bottom: 16px;
        }
        .final-cta p {
            font-size: 17px;
            opacity: 0.85;
            margin-bottom: 32px;
        }
        .final-cta .btn-primary-cta {
            background: var(--gold);
            color: #fff;
            font-weight: 700;
            padding: 15px 40px;
            border-radius: 10px;
            border: none;
            font-size: 16px;
            box-shadow: 0 10px 30px rgba(201,162,39,0.35);
            transition: all 0.2s;
        }
        .final-cta .btn-primary-cta:hover {
            background: var(--gold-dark);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ============ FOOTER ============ */
        .site-footer {
            background: var(--navy-dark);
            color: rgba(255,255,255,0.8);
            padding: 40px 0 20px;
        }
        .site-footer h6 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .site-footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            line-height: 2;
            display: block;
            transition: color 0.2s;
        }
        .site-footer a:hover { color: var(--gold-light); }
        .site-footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 30px;
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
            opacity: 0.7;
        }

        /* ============ FILTERS ============ */
        .filter-pills .btn-filter {
            background: #fff;
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin: 4px;
            transition: all 0.2s;
        }
        .filter-pills .btn-filter:hover {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }
        .filter-pills .btn-filter.active {
            background: var(--navy);
            color: #fff;
            border-color: var(--navy);
        }

        /* ============ EMPTY STATE ============ */
        .empty-ads {
            text-align: center;
            padding: 60px 20px;
            background: var(--gray-50);
            border-radius: 20px;
            color: var(--gray-500);
        }
        .empty-ads i {
            font-size: 64px;
            color: var(--gray-200);
            margin-bottom: 16px;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 768px) {
            .hero h1 { font-size: 34px; }
            .hero { padding: 50px 0; }
            .section-title { font-size: 26px; }
            .stat-item .stat-value { font-size: 26px; }
            .stat-divider { border-right: none; border-bottom: 1px solid var(--gray-200); padding-bottom: 20px; margin-bottom: 20px; }
            .final-cta h2 { font-size: 26px; }
            .package-card .pkg-price { font-size: 32px; }
        }
    </style>
</head>
<body>

{{-- ============ NAVBAR ============ --}}
<nav class="site-navbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
                <img src="{{ asset('images/tantrade-logo.jpg') }}" alt="TANTRADE" class="brand-logo-img">
            </a>
            <div class="d-none d-lg-flex align-items-center">
                <a href="#ads" class="nav-link">{{ __('home.nav.ads') }}</a>
                <a href="#why" class="nav-link">{{ __('home.nav.why') }}</a>
                <a href="#packages" class="nav-link">{{ __('home.nav.packages') }}</a>
                <a href="#contact" class="nav-link">{{ __('home.nav.contact') }}</a>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    @include('partials.language-switcher')
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-login">Dashboard <i class="bi bi-arrow-right ms-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">{{ __('common.sign_in') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-eyebrow">
                    <i class="bi bi-megaphone-fill me-1"></i> {{ __('home.hero.badge') }}
                </div>
                <h1>{{ __('home.hero.title_line1') }} <br><span class="accent">{{ __('home.hero.title_line2') }}</span></h1>
                <p class="lead">
                    {{ __('home.hero.subtitle') }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#packages" class="btn btn-primary-cta">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>{{ __('home.hero.cta_primary') }}
                    </a>
                    <a href="#ads" class="btn btn-outline-cta">
                        <i class="bi bi-grid-fill me-2"></i>Browse Ads
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-preview">
                    <div class="preview-label"><i class="bi bi-star-fill me-1"></i> {{ __('home.hero.featured_label') }}</div>
                    @if($featuredAds->isNotEmpty())
                        @php $fp = $featuredAds->first(); @endphp
                        <div class="preview-card">
                            <div class="preview-image">
                                @if($fp->image_url)
                                    <img src="{{ $fp->image_url }}" alt="{{ $fp->advertisement_title }}">
                                @else
                                    <i class="bi bi-image"></i>
                                @endif
                            </div>
                            <div class="preview-body">
                                <h6>{{ Str::limit($fp->advertisement_title, 60) }}</h6>
                                <p>{{ Str::limit($fp->imageDescription ?? __('home.hero.default_description'), 80) }}</p>
                            </div>
                        </div>
                    @else
                        <div class="preview-card">
                            <div class="preview-image"><i class="bi bi-image"></i></div>
                            <div class="preview-body">
                                <h6>{{ __('home.hero.empty_title') }}</h6>
                                <p>{{ __('home.hero.empty_subtitle') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="stats-bar">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md stat-divider"><div class="stat-item"><div class="stat-value">238</div><div class="stat-label">{{ __('home.stats.products') }}</div></div></div>
            <div class="col-6 col-md stat-divider"><div class="stat-item"><div class="stat-value">220</div><div class="stat-label">{{ __('home.stats.markets') }}</div></div></div>
            <div class="col-6 col-md stat-divider"><div class="stat-item"><div class="stat-value">32</div><div class="stat-label">{{ __('home.stats.sectors') }}</div></div></div>
            <div class="col-6 col-md stat-divider"><div class="stat-item"><div class="stat-value">165</div><div class="stat-label">{{ __('home.stats.councils') }}</div></div></div>
            <div class="col-6 col-md"><div class="stat-item"><div class="stat-value">32</div><div class="stat-label">{{ __('home.stats.regions') }}</div></div></div>
        </div>
    </div>
</section>

{{-- ============ ADS GRID ============ --}}
<section id="ads" style="padding: 80px 0;">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">{{ __('home.ads_section.eyebrow') }}</div>
            <h2 class="section-title">{{ __('home.ads_section.title') }}</h2>
            <p class="section-subtitle mx-auto">
                {{ __('home.ads_section.subtitle') }}
            </p>
        </div>

        @if($categories->isNotEmpty())
            <div class="filter-pills text-center mb-4">
                <button class="btn btn-filter active" data-filter="all">{{ __('home.ads_section.filter_all') }}</button>
                @foreach($categories as $cat)
                    <button class="btn btn-filter" data-filter="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        @endif

        @if($liveAds->count() > 0)
            <div class="row g-4" id="adsGrid">
                @foreach($liveAds as $ad)
                    <div class="col-md-6 col-lg-4 ad-grid-item" data-category="{{ $ad->category ?? 'all' }}">
                        <div class="ad-card">
                            <div class="ad-image">
                                @if($ad->image_url)
                                    <img src="{{ $ad->image_url }}" alt="{{ $ad->advertisement_title }}">
                                @else
                                    {{ strtoupper(substr(preg_replace('/\s+/', '', $ad->advertisement_title ?? 'AD'), 0, 2)) }}
                                @endif
                                @if(in_array($ad->package_type, ['featured','premium']))
                                    <span class="featured-badge">★ {{ __("home.ads_section.featured_badge") }}</span>
                                @endif
                            </div>
                            <div class="ad-impression-tracker" data-ad-id="{{ $ad->advertisement_id }}"></div>
                            <div class="ad-body">
                                @if($ad->category)
                                    <div class="ad-category">{{ $ad->category }}</div>
                                @endif
                                <div class="ad-title">{{ $ad->advertisement_title }}</div>
                                <div class="ad-desc">{{ $ad->imageDescription ?? __('home.ads_section.default_desc') }}</div>
                                <div class="ad-footer">
                                    <a href="{{ route('ads.go', $ad->advertisement_id) }}" target="_blank" rel="noopener" class="ad-link">
                                        {{ __('home.ads_section.learn_more') }} <i class="bi bi-arrow-right"></i>
                                    </a>
                                    @if($ad->region)
                                        <span class="ad-region"><i class="bi bi-geo-alt"></i> {{ $ad->region }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $liveAds->links() }}
            </div>
        @else
            <div class="empty-ads">
                <i class="bi bi-megaphone d-block"></i>
                <h4 class="mt-3">{{ __('home.ads_section.empty_title') }}</h4>
                <p>{{ __('home.ads_section.empty_text') }}</p>
                <a href="#packages" class="btn btn-primary-cta mt-3">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i>Post Your Ad
                </a>
            </div>
        @endif
    </div>
</section>

{{-- ============ WHY ADVERTISE ============ --}}
<section id="why" class="why-section">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">{{ __('home.why_section.eyebrow') }}</div>
            <h2 class="section-title">{{ __('home.why_section.title') }}</h2>
            <p class="section-subtitle mx-auto">
                {{ __('home.why_section.subtitle') }}
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-patch-check-fill"></i></div>
                    <h5>{{ __('home.why_section.made_in_tz_title') }}</h5>
                    <p>{{ __('home.why_section.made_in_tz_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-people-fill"></i></div>
                    <h5>{{ __('home.why_section.b2b_title') }}</h5>
                    <p>{{ __('home.why_section.b2b_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5>{{ __('home.why_section.data_title') }}</h5>
                    <p>{{ __('home.why_section.data_desc') }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-globe2"></i></div>
                    <h5>{{ __('home.why_section.reach_title') }}</h5>
                    <p>{{ __('home.why_section.reach_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ PACKAGES ============ --}}
<section id="packages" style="padding: 80px 0;">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">{{ __('home.packages_section.eyebrow') }}</div>
            <h2 class="section-title">{{ __('home.packages_section.title') }}</h2>
            <p class="section-subtitle mx-auto">
                {{ __('home.packages_section.subtitle') }}
            </p>
        </div>
        <div class="row g-4 align-items-stretch">
            {{-- Basic --}}
            <div class="col-md-6 col-lg-4">
                <div class="package-card">
                    <h4>{{ __('home.packages.basic.label') }}</h4>
                    <div class="pkg-price">TSh 50K <small>{{ __('home.packages.basic.duration') }}</small></div>
                    <div class="pkg-duration">{{ __('home.packages.basic.tagline') }}</div>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> 1 ad on the grid</li>
                        <li><i class="bi bi-check-circle-fill"></i> 1 image</li>
                        <li><i class="bi bi-check-circle-fill"></i> Short description</li>
                        <li><i class="bi bi-check-circle-fill"></i> Admin verification</li>
                        <li><i class="bi bi-check-circle-fill"></i> Views/clicks report</li>
                    </ul>
                    <a href="{{ route('login') }}" class="pkg-cta">{{ __('home.packages_section.choose') }} {{ __('home.packages.basic.label') }}</a>
                </div>
            </div>
            {{-- Premium --}}
            <div class="col-md-6 col-lg-4">
                <div class="package-card featured-pkg">
                    <span class="pkg-badge">★ {{ __('home.packages_section.popular') }}</span>
                    <h4>{{ __('home.packages.premium.label') }}</h4>
                    <div class="pkg-price">TSh 150K <small>{{ __('home.packages.premium.duration') }}</small></div>
                    <div class="pkg-duration">{{ __('home.packages.premium.tagline') }}</div>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> 1 highlighted ad</li>
                        <li><i class="bi bi-check-circle-fill"></i> 3 images</li>
                        <li><i class="bi bi-check-circle-fill"></i> Full description + link</li>
                        <li><i class="bi bi-check-circle-fill"></i> Priority on the grid</li>
                        <li><i class="bi bi-check-circle-fill"></i> Detailed performance report</li>
                    </ul>
                    <a href="{{ route('login') }}" class="pkg-cta">{{ __('home.packages_section.choose') }} {{ __('home.packages.premium.label') }}</a>
                </div>
            </div>
            {{-- Featured --}}
            <div class="col-md-6 col-lg-4">
                <div class="package-card">
                    <h4>{{ __('home.packages.featured.label') }}</h4>
                    <div class="pkg-price">TSh 500K <small>{{ __('home.packages.featured.duration') }}</small></div>
                    <div class="pkg-duration">{{ __('home.packages.featured.tagline') }}</div>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> Ad in the homepage carousel</li>
                        <li><i class="bi bi-check-circle-fill"></i> 6 gallery images</li>
                        <li><i class="bi bi-check-circle-fill"></i> Description + video/link</li>
                        <li><i class="bi bi-check-circle-fill"></i> Featured badge</li>
                        <li><i class="bi bi-check-circle-fill"></i> Full report + analytics</li>
                    </ul>
                    <a href="{{ route('login') }}" class="pkg-cta">{{ __('home.packages_section.choose') }} {{ __('home.packages.featured.label') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FINAL CTA ============ --}}
<section class="final-cta" id="contact">
    <div class="container">
        <h2>{{ __('home.cta_section.title') }}</h2>
        <p>{{ __('home.cta_section.subtitle') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-primary-cta">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>{{ __('home.hero.cta_primary') }}
            </a>
            <a href="mailto:info@tantrade.go.tz" class="btn btn-outline-cta">
                <i class="bi bi-envelope me-2"></i>info@tantrade.go.tz
            </a>
        </div>
    </div>
</section>

{{-- ============ FOOTER ============ --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <img src="{{ asset('images/tantrade-logo.jpg') }}" alt="TANTRADE" style="height: 44px; background: #fff; padding: 6px 10px; border-radius: 8px; margin-bottom: 12px;">
                <p style="font-size: 13px; line-height: 1.7; opacity: 0.7;">
                    {{ __('home.footer.about') }}
                </p>
            </div>
            <div class="col-md-2">
                <h6>{{ __('home.nav.ads') }}</h6>
                <a href="#ads">{{ __('home.footer.view_all') }}</a>
                <a href="#packages">{{ __('home.nav.packages') }}</a>
                <a href="#why">{{ __('home.nav.why') }}</a>
            </div>
            <div class="col-md-2">
                <h6>TanTrade</h6>
                <a href="#">{{ __('home.footer.about_us') }}</a>
                <a href="#">{{ __('home.footer.services') }}</a>
                <a href="#">{{ __('home.footer.news') }}</a>
            </div>
            <div class="col-md-4">
                <h6>{{ __('home.nav.contact') }}</h6>
                <a href="mailto:info@tantrade.go.tz"><i class="bi bi-envelope me-2"></i>info@tantrade.go.tz</a>
                <a href="tel:+255000000000"><i class="bi bi-telephone me-2"></i>+255 000 000 000</a>
                <a href="#"><i class="bi bi-geo-alt me-2"></i>{{ __('home.footer.address') }}</a>
            </div>
        </div>
        <div class="footer-bottom">
            © {{ date('Y') }} Tanzania Trade Development Authority · {{ __('home.footer.copyright') }}
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Filter buttons
    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-filter').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            document.querySelectorAll('.ad-grid-item').forEach(item => {
                const cat = item.dataset.category || 'all';
                item.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
            });
        });
    });
</script>
<script>
    // === Ad Impression Tracking ===
    (function() {
        if (!('IntersectionObserver' in window)) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!csrfToken) return;

        const fired = new Set();

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const adId = entry.target.dataset.adId;
                if (!adId || fired.has(adId)) return;

                // Session dedup
                const sessionKey = 'ad_impression_' + adId;
                if (sessionStorage.getItem(sessionKey)) {
                    fired.add(adId);
                    return;
                }

                fired.add(adId);
                sessionStorage.setItem(sessionKey, '1');

                fetch('/ads/' + encodeURIComponent(adId) + '/impression', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: '{}',
                    keepalive: true
                }).catch(() => {});
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.ad-impression-tracker').forEach(el => observer.observe(el));
    })();
</script>
</body>
</html>