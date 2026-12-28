<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Space Allocation Management System of the Tanzania Trade Development Authority. Book exhibition space, apply for trade permits, and access SabaSaba services.">
    <title>Space Allocation Management System | TanTrade</title>
    <link rel="icon" href="{{ asset('images/tanzania-coat-of-arms.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('frontEndAssets/css/font-awesome.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Source Sans 3', 'Segoe UI', sans-serif;
            color: var(--sams-text);
            background: #fff;
        }

        .skip-link {
            position: absolute;
            left: -999px;
            top: 8px;
            background: #fff;
            color: var(--sams-blue);
            padding: 8px 12px;
            z-index: 5000;
        }
        .skip-link:focus { left: 8px; }

        .hero {
            background: #0b1f33;
            color: #fff;
            position: relative;
        }
        .hero-fallback {
            background: var(--sams-blue);
            padding: 56px 0 48px;
        }
        .hero h1 {
            font-size: 40px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0 0 12px;
        }
        .hero p.lead {
            font-size: 18px;
            max-width: 640px;
            margin-bottom: 22px;
            opacity: 0.95;
        }
        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }
        .hero-meta span {
            border: 1px solid rgba(255,255,255,0.4);
            padding: 6px 10px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-hero {
            display: inline-block;
            background: #fff;
            color: var(--sams-blue);
            font-weight: 700;
            padding: 11px 18px;
            text-decoration: none;
            margin: 0 8px 8px 0;
            border: 0;
            cursor: pointer;
        }
        .btn-hero:hover { background: #e8f4fe; color: var(--sams-blue-dark); }
        .btn-hero-outline {
            display: inline-block;
            border: 1px solid #fff;
            color: #fff;
            font-weight: 700;
            padding: 10px 18px;
            text-decoration: none;
            margin: 0 8px 8px 0;
            background: transparent;
            cursor: pointer;
        }
        .btn-hero-outline:hover { background: rgba(255,255,255,0.12); color: #fff; }

        .hero-slider {
            position: relative;
            overflow: hidden;
            height: 460px;
            background: #0b1f33;
        }
        .hero-slide {
            display: none;
            position: absolute;
            inset: 0;
        }
        .hero-slide.is-active {
            display: block;
        }
        .hero-slide img {
            width: 100%;
            height: 460px;
            object-fit: contain;
            display: block;
            background: #0b1f33;
        }
        .hero-slide-caption {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 72px 0 40px;
            background: linear-gradient(180deg, rgba(11,31,51,0) 0%, rgba(11,31,51,0.88) 68%);
        }
        .hero-slide-caption h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 8px;
        }
        .hero-slide-caption p {
            margin: 0 0 14px;
            max-width: 680px;
            font-size: 16px;
            opacity: 0.95;
        }
        .hero-slide-caption a.ad-link {
            display: inline-block;
            background: #fff;
            color: var(--sams-blue);
            font-weight: 700;
            padding: 9px 16px;
            text-decoration: none;
        }
        .hero-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border: 0;
            background: rgba(255,255,255,0.92);
            color: var(--sams-text);
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            z-index: 2;
        }
        .hero-nav.prev { left: 16px; }
        .hero-nav.next { right: 16px; }
        .hero-dots {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 12px;
            display: flex;
            justify-content: center;
            gap: 8px;
            z-index: 2;
        }
        .hero-dots button {
            width: 10px;
            height: 10px;
            border: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.45);
            padding: 0;
            cursor: pointer;
        }
        .hero-dots button.is-active { background: #fff; }
        .hero-actions {
            background: var(--sams-blue);
            padding: 16px 0;
        }
        .hero-actions .btn-hero-outline {
            border-color: #fff;
        }
        .swal2-container.sams-howto-wrap {
            background: rgba(15, 35, 55, 0.48);
        }
        .swal2-container.sams-howto-backdrop-show {
            animation: sams-howto-backdrop-in 0.28s ease-out both;
        }
        .swal2-container.sams-howto-backdrop-hide {
            animation: sams-howto-backdrop-out 0.2s ease-in both;
        }
        .swal2-popup.sams-howto-show {
            animation: sams-howto-in 0.42s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .swal2-popup.sams-howto-hide {
            animation: sams-howto-out 0.22s ease-in both;
        }
        .swal2-popup.sams-howto-show .sams-howto-gif {
            animation: sams-howto-gif-in 0.5s 0.12s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .swal2-popup.sams-howto-show .sams-howto-steps li {
            opacity: 0;
            animation: sams-howto-step-in 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .swal2-popup.sams-howto-show .sams-howto-steps li:nth-child(1) { animation-delay: 0s; }
        .swal2-popup.sams-howto-show .sams-howto-steps li:nth-child(2) { animation-delay: 1s; }
        .swal2-popup.sams-howto-show .sams-howto-steps li:nth-child(3) { animation-delay: 2s; }
        .swal2-popup.sams-howto-show .sams-howto-steps li:nth-child(4) { animation-delay: 3s; }
        .swal2-popup.sams-howto-show .sams-howto-contact {
            opacity: 0;
            animation: sams-howto-step-in 0.4s 4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .swal2-popup.sams-howto-show .swal2-actions {
            animation: sams-howto-step-in 0.36s 0.2s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes sams-howto-backdrop-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes sams-howto-backdrop-out {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        @keyframes sams-howto-in {
            from {
                opacity: 0;
                transform: translateY(22px) scale(0.94);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes sams-howto-out {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(12px) scale(0.96);
            }
        }
        @keyframes sams-howto-gif-in {
            from {
                opacity: 0;
                transform: scale(0.6);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        @keyframes sams-howto-step-in {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .swal2-container.sams-howto-backdrop-show,
            .swal2-container.sams-howto-backdrop-hide,
            .swal2-popup.sams-howto-show,
            .swal2-popup.sams-howto-hide,
            .swal2-popup.sams-howto-show .sams-howto-gif,
            .swal2-popup.sams-howto-show .sams-howto-steps li,
            .swal2-popup.sams-howto-show .sams-howto-contact,
            .swal2-popup.sams-howto-show .swal2-actions {
                animation: none;
                opacity: 1;
            }
        }
        .swal2-popup.sams-howto {
            font-family: 'Source Sans 3', 'Segoe UI', sans-serif;
            width: 36em;
            max-width: calc(100vw - 24px);
            padding: 22px 22px 18px;
            border: 2px solid var(--sams-blue);
            border-radius: 18px;
            box-shadow: 0 18px 40px rgba(15, 35, 55, 0.22);
            overflow: hidden;
        }
        .swal2-popup.sams-howto .sams-howto-gif {
            position: absolute;
            top: 16px;
            left: 16px;
            width: 52px;
            height: 52px;
        }
        .swal2-popup.sams-howto .swal2-close {
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            color: var(--sams-muted);
            font-size: 1.4em;
        }
        .swal2-popup.sams-howto .swal2-close:hover,
        .swal2-popup.sams-howto .swal2-close:focus {
            background: var(--sams-soft);
            color: var(--sams-blue);
        }
        .swal2-popup.sams-howto .swal2-title {
            padding: 8px 40px 4px 64px;
            text-align: left;
            font-size: 1.22em;
            line-height: 1.35;
            color: var(--sams-text);
        }
        .swal2-popup.sams-howto .swal2-title strong {
            color: #198754;
        }
        .swal2-popup.sams-howto .swal2-html-container {
            margin: 12px 0 0;
            padding: 0;
            text-align: left;
            color: var(--sams-muted);
        }
        .sams-open-copy {
            margin: 0;
            padding: 14px 14px;
            background: #fff5f5;
            border: 1px solid #f3c1c1;
            border-radius: 12px;
            color: var(--sams-text);
            font-size: 16px;
            line-height: 1.5;
        }
        .sams-open-copy strong {
            color: #198754;
        }
        .sams-howto-heading {
            margin: 14px 0 10px;
            color: var(--sams-text);
            font-size: 1.05em;
            font-weight: 700;
            line-height: 1.35;
        }
        .sams-howto-steps {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 8px;
        }
        .sams-howto-steps li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0;
            padding: 10px 12px;
            background: var(--sams-soft);
            border: 1px solid var(--sams-line);
            border-radius: 12px;
            color: var(--sams-text);
            font-size: 14px;
            line-height: 1.45;
            opacity: 0;
        }
        .sams-howto-steps .step-no {
            flex: 0 0 24px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--sams-blue);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sams-howto-contact {
            margin-top: 12px;
            padding: 12px 14px;
            background: var(--sams-soft);
            border: 1px solid var(--sams-line);
            border-radius: 12px;
            opacity: 0;
        }
        .sams-howto-contact p {
            margin: 0 0 8px;
            color: var(--sams-text);
            font-size: 14px;
            font-weight: 700;
        }
        .sams-howto-contact a {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
            color: var(--sams-blue);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .sams-howto-contact a:hover,
        .sams-howto-contact a:focus {
            color: var(--sams-blue-dark);
            text-decoration: underline;
        }
        .sams-howto-contact i {
            width: 18px;
            color: var(--sams-blue);
            font-size: 15px;
            text-align: center;
        }
        .swal2-popup.sams-howto .swal2-actions {
            width: 100%;
            margin: 16px 0 0;
            padding-top: 14px;
            border-top: 1px solid var(--sams-line);
            gap: 8px;
        }
        .swal2-confirm.sams-howto-btn,
        .swal2-cancel.sams-howto-close {
            min-width: 108px;
            min-height: 42px;
            margin: 0;
            border-radius: 999px !important;
            font-weight: 700;
            box-shadow: none !important;
        }
        .swal2-confirm.sams-howto-btn {
            background: var(--sams-blue) !important;
        }
        .swal2-confirm.sams-howto-btn:hover,
        .swal2-confirm.sams-howto-btn:focus {
            background: var(--sams-blue-dark) !important;
        }
        .swal2-cancel.sams-howto-close {
            background: #fff !important;
            color: var(--sams-text) !important;
            border: 1px solid var(--sams-line) !important;
        }
        .swal2-cancel.sams-howto-close:hover,
        .swal2-cancel.sams-howto-close:focus {
            border-color: var(--sams-blue) !important;
            color: var(--sams-blue) !important;
        }
        @media (max-width: 575px) {
            .swal2-popup.sams-howto {
                padding: 18px 14px 14px;
                border-radius: 16px;
            }
            .swal2-popup.sams-howto .swal2-title {
                padding-left: 60px;
                font-size: 1.12em;
            }
            .swal2-popup.sams-howto .swal2-actions {
                flex-direction: column-reverse;
            }
            .swal2-confirm.sams-howto-btn,
            .swal2-cancel.sams-howto-close {
                width: 100%;
            }
        }

        .section {
            padding: 52px 0;
        }
        .section.alt { background: var(--sams-soft); }
        .section h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 8px;
        }
        .section .intro {
            color: var(--sams-muted);
            max-width: 680px;
            margin-bottom: 28px;
        }

        .info-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-top: 3px solid var(--sams-blue);
            padding: 22px 20px;
            color: inherit;
        }
        .info-card:hover {
            border-color: var(--sams-blue);
        }
        .info-card i {
            color: var(--sams-blue);
            font-size: 26px;
            margin-bottom: 12px;
        }
        .info-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 8px;
        }
        .info-card p {
            margin: 0 0 16px;
            color: var(--sams-muted);
            font-size: 15px;
            line-height: 1.55;
            flex: 1;
        }
        .info-card .read-more {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--sams-blue);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }
        .info-card .read-more:hover {
            color: var(--sams-blue-dark);
            text-decoration: underline;
        }

        .stats {
            background: #111827;
            color: #fff;
            padding: 28px 0;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 700;
        }
        .stat-label {
            font-size: 13px;
            opacity: 0.8;
        }

        .sponsor-logo {
            max-height: 64px;
            max-width: 140px;
            object-fit: contain;
        }

        .site-footer {
            background: #111827;
            color: rgba(255,255,255,0.82);
            padding: 18px 0 12px;
        }
        .site-footer h3 {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin: 0 0 8px;
        }
        .site-footer p {
            margin: 0;
            font-size: 13px;
            line-height: 1.45;
        }
        .site-footer a {
            color: rgba(255,255,255,0.82);
            text-decoration: none;
        }
        .site-footer a:hover { color: #fff; }
        .footer-contact a,
        .footer-links a {
            display: inline-block;
            font-size: 13px;
            line-height: 1.5;
        }
        .footer-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2px 16px;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.12);
            margin-top: 12px;
            padding-top: 10px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .hero-fallback { padding: 36px 0; }
            .hero h1 { font-size: 30px; }
            .hero-slider,
            .hero-slide img { height: 320px; }
            .hero-slide-caption { padding: 56px 48px 42px; }
            .hero-slide-caption h2 { font-size: 22px; }
            .hero-nav { width: 36px; height: 36px; top: 38%; }
            .section { padding: 36px 0; }
            .site-footer { padding: 14px 0 10px; }
            .site-footer .row > [class*="col-"] { margin-bottom: 8px; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    @include('FrontEnd.Public_Pages.Layouts.Header')

    <main id="main">
        <section class="hero">
            @if(isset($slidings) && $slidings->count())
                <div class="hero-slider" id="heroSlider" aria-roledescription="carousel" aria-label="Advertisements">
                    @foreach ($slidings as $index => $ad)
                        @php
                            $adImage = $ad->image_url;
                            if ($ad->slidingImage && !preg_match('/^https?:\/\//i', $ad->slidingImage) && !file_exists(public_path($ad->slidingImage))) {
                                $adImage = asset('uploadedFiles/' . ltrim($ad->slidingImage, '/'));
                            }
                        @endphp
                        <article class="hero-slide {{ $index === 0 ? 'is-active' : '' }}" data-slide="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                            <img src="{{ $adImage ?: asset('images/ditflogo.jpg') }}" alt="{{ $ad->advertisement_title }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/ditflogo.jpg') }}';">
                            <div class="hero-slide-caption">
                                <div class="container">
                                    <h2>{{ $ad->advertisement_title }}</h2>
                                    @if (!empty($ad->imageDescription))
                                        <p>{{ $ad->imageDescription }}</p>
                                    @endif
                                    @if (!empty($ad->advertisement_link))
                                        <a class="ad-link" href="{{ $ad->advertisement_link }}" target="_blank" rel="noopener">View advertisement</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                    @if ($slidings->count() > 1)
                        <button type="button" class="hero-nav prev" aria-label="Previous advertisement">‹</button>
                        <button type="button" class="hero-nav next" aria-label="Next advertisement">›</button>
                        <div class="hero-dots" role="tablist" aria-label="Advertisement slides">
                            @foreach ($slidings as $index => $ad)
                                <button type="button" class="{{ $index === 0 ? 'is-active' : '' }}" data-slide-to="{{ $index }}" aria-label="Show advertisement {{ $index + 1 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="hero-fallback">
                    <div class="container">
                        <h1>Space Allocation Management System</h1>
                        <p class="lead">
                            Apply for exhibition space, manage trade fair participation, and access Tanzania Trade Development Authority services for SabaSaba and other trade promotion events.
                        </p>
                        <div class="hero-meta">
                            @if (!empty($activeEvent?->event_name))
                                <span>{{ $activeEvent->event_name }}</span>
                            @endif
                            @if (!empty($activeEvent?->event_start_date) && !empty($activeEvent?->event_end_date))
                                <span>{{ date('d M Y', strtotime($activeEvent->event_start_date)) }} – {{ date('d M Y', strtotime($activeEvent->event_end_date)) }}</span>
                            @endif
                            @if (!empty($activeEvent?->event_location))
                                <span>{{ $activeEvent->event_location }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            <div class="hero-actions">
                <div class="container">
                    <a class="btn-hero" href="{{ route('exhibition_space_booking.index') }}">Book exhibition space</a>
                    <a class="btn-hero-outline" href="{{ route('login') }}">Login to SAMS</a>
                    <button type="button" class="btn-hero-outline" id="howToBookBtn">How to book</button>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <div class="row text-center g-3">
                    <div class="col-md-4">
                        <div class="stat-value">500,000 +</div>
                        <div class="stat-label">Total Visitors</div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-value">4,000 +</div>
                        <div class="stat-label">Total Exhibitors</div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-value">20+</div>
                        <div class="stat-label">Total Countries</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section alt">
            <div class="container">
                <h2>About SabaSaba</h2>
                <p class="intro">Find official event information before you visit or exhibit.</p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <article class="info-card">
                            <i class="bi bi-info-circle"></i>
                            <h3>Understanding SabaSaba</h3>
                            <p>The Dar es Salaam International Trade Fair, known as SabaSaba, is TanTrade’s annual exhibition at Mwalimu J.K. Nyerere Trade Fair Grounds. It brings together exhibitors, buyers, and visitors to promote trade in Tanzania and the region.</p>
                            <a class="read-more" href="{{ route('About_ditf') }}">Read more <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="info-card">
                            <i class="bi bi-journal-text"></i>
                            <h3>Event programs</h3>
                            <p>The exhibition programme sets out the official schedule, ceremonies, and activities for the current SabaSaba. Exhibitors and visitors can use it to plan meetings, visits, and participation during the fair.</p>
                            <a class="read-more" href="{{ route('preview_programs.index') }}">Read more <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="info-card">
                            <i class="bi bi-geo-alt"></i>
                            <h3>Ground map</h3>
                            <p>Mwalimu Nyerere International Fair Grounds hosts SabaSaba along Kilwa Road in Dar es Salaam. The ground map helps visitors locate pavilions, halls, and facilities across the exhibition site.</p>
                            <a class="read-more" href="{{ route('ditf_map') }}">Read more <i class="bi bi-arrow-right"></i></a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        @if(isset($sponsors) && $sponsors->count())
            <section class="section">
                <div class="container">
                    <h2>Our sponsors</h2>
                    <p class="intro">Organisations supporting the exhibition.</p>
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        @foreach ($sponsors as $sponsor)
                            <a href="{{ $sponsor->sponsor_website ?: '#' }}" target="_blank" rel="noopener" title="{{ $sponsor->sponsor_name }}">
                                <img class="sponsor-logo" src="{{ asset('VirtualImages/'.$sponsor->sponsor_logo) }}" alt="{{ $sponsor->sponsor_name }}">
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-3 align-items-start">
                <div class="col-6 col-md-4">
                    <h3>TanTrade SAMS</h3>
                    <p>Tanzania Trade Development Authority<br>P.O. Box 5402, Dar es Salaam</p>
                </div>
                <div class="col-6 col-md-3 footer-contact">
                    <h3>Contact</h3>
                    <a href="mailto:dtp@tantrade.go.tz">dtp@tantrade.go.tz</a><br>
                    <a href="tel:+255733002014">+255 733 002 014</a><br>
                    <a href="https://www.tantrade.go.tz/" target="_blank" rel="noopener">tantrade.go.tz</a>
                </div>
                <div class="col-12 col-md-5">
                    <h3>Quick links</h3>
                    <div class="footer-links">
                        <a href="{{ route('exhibition_space_booking.index') }}">Book exhibition space</a>
                        <a href="{{ url('/ePermit') }}">Apply event permit</a>
                        <a href="{{ route('discover_exhibitor.index') }}">Discover exhibitors</a>
                        <a href="{{ route('About_ditf') }}">Understanding SabaSaba</a>
                        <a href="{{ route('login') }}">SAMS login</a>
                        <a href="{{ route('registration') }}">Create an account</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} Tanzania Trade Development Authority. All rights reserved.
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var heroSliderApi = null;
        var bookingOpenEventName = @json(optional($activeEvent)->event_name ?: 'the active exhibition');
        var attentionGif = '{{ asset('images/booking-open-attention.gif') }}';

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function attachAttentionGif(popup) {
            var gif = document.createElement('img');
            gif.src = attentionGif;
            gif.alt = '';
            gif.className = 'sams-howto-gif';
            popup.appendChild(gif);
        }

        function cleanupNotice(restartSlider) {
            window.setTimeout(function () {
                document.querySelectorAll('.swal2-container').forEach(function (el) {
                    el.remove();
                });
                document.body.classList.remove('swal2-shown', 'swal2-height-auto');
                document.documentElement.classList.remove('swal2-shown', 'swal2-height-auto');
                if (restartSlider && heroSliderApi) {
                    heroSliderApi.startAutoplay();
                }
            }, 240);
        }

        function noticeMotion() {
            return {
                showClass: {
                    popup: 'sams-howto-show',
                    backdrop: 'sams-howto-backdrop-show',
                    icon: ''
                },
                hideClass: {
                    popup: 'sams-howto-hide',
                    backdrop: 'sams-howto-backdrop-hide',
                    icon: ''
                }
            };
        }

        function showHowToBook() {
            if (heroSliderApi) {
                heroSliderApi.stopAutoplay();
            }
            Swal.fire(Object.assign({
                title: 'Space Booking for <strong>' + escapeHtml(bookingOpenEventName) + '</strong> is Open',
                html: '<h3 class="sams-howto-heading">How to book exhibition space</h3><ol class="sams-howto-steps"><li><span class="step-no">1</span><span>Create or login to your SAMS account.</span></li><li><span class="step-no">2</span><span>Register your company or institution with TanTrade.</span></li><li><span class="step-no">3</span><span>Choose an available pavilion, booth, or open space.</span></li><li><span class="step-no">4</span><span>Submit the booking and follow the invoice for payment.</span></li></ol><div class="sams-howto-contact"><p>For more information</p><a href="mailto:dtp@tantrade.go.tz"><i class="bi bi-envelope" aria-hidden="true"></i><span>dtp@tantrade.go.tz</span></a><a href="tel:+255733002014"><i class="bi bi-telephone" aria-hidden="true"></i><span>+255 733 002 014</span></a></div>',
                confirmButtonText: 'Book Now',
                cancelButtonText: 'Close',
                showCancelButton: true,
                showCloseButton: true,
                reverseButtons: true,
                allowOutsideClick: true,
                position: 'center',
                customClass: {
                    container: 'sams-howto-wrap',
                    popup: 'sams-howto',
                    confirmButton: 'sams-howto-btn',
                    cancelButton: 'sams-howto-close'
                },
                didOpen: attachAttentionGif,
                didClose: function () {
                    cleanupNotice(true);
                }
            }, noticeMotion())).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = '{{ route('exhibition_space_booking.index') }}';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            var howToBtn = document.getElementById('howToBookBtn');
            if (howToBtn) {
                howToBtn.addEventListener('click', showHowToBook);
            }

            var slider = document.getElementById('heroSlider');
            if (slider) {
                var slides = Array.prototype.slice.call(slider.querySelectorAll('.hero-slide'));
                var dots = Array.prototype.slice.call(slider.querySelectorAll('.hero-dots button'));
                var index = 0;
                var timer = null;

                function showSlide(nextIndex) {
                    index = (nextIndex + slides.length) % slides.length;
                    slides.forEach(function (slide, i) {
                        slide.classList.toggle('is-active', i === index);
                        slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
                    });
                    dots.forEach(function (dot, i) {
                        dot.classList.toggle('is-active', i === index);
                    });
                }

                function startAutoplay() {
                    stopAutoplay();
                    if (slides.length < 2 || document.querySelector('.swal2-container')) {
                        return;
                    }
                    timer = setInterval(function () {
                        showSlide(index + 1);
                    }, 5000);
                }

                function stopAutoplay() {
                    if (timer) {
                        clearInterval(timer);
                        timer = null;
                    }
                }

                heroSliderApi = { startAutoplay: startAutoplay, stopAutoplay: stopAutoplay };

                var prev = slider.querySelector('.hero-nav.prev');
                var next = slider.querySelector('.hero-nav.next');
                if (prev) {
                    prev.addEventListener('click', function () {
                        showSlide(index - 1);
                        startAutoplay();
                    });
                }
                if (next) {
                    next.addEventListener('click', function () {
                        showSlide(index + 1);
                        startAutoplay();
                    });
                }
                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        showSlide(parseInt(dot.getAttribute('data-slide-to'), 10));
                        startAutoplay();
                    });
                });

                slider.addEventListener('mouseenter', stopAutoplay);
                slider.addEventListener('mouseleave', startAutoplay);
                document.addEventListener('keydown', function (event) {
                    if (document.querySelector('.swal2-container')) {
                        return;
                    }
                    if (event.key === 'ArrowLeft') {
                        showSlide(index - 1);
                        startAutoplay();
                    }
                    if (event.key === 'ArrowRight') {
                        showSlide(index + 1);
                        startAutoplay();
                    }
                });
                showSlide(0);
                startAutoplay();
            }

            showHowToBook();
        });
    </script>
</body>
</html>
