<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sponsorship Packages | {{ env('APP_NAME') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .sponsor-page {
            padding: 24px 0 40px;
            background: #f7fafc;
        }
        .sponsor-intro {
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 20px 22px;
            margin-bottom: 18px;
        }
        .sponsor-intro h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 8px;
        }
        .sponsor-intro p {
            color: #5f6b76;
            margin: 0;
            max-width: 860px;
            line-height: 1.55;
        }
        .sponsor-benefits {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }
        .sponsor-benefit {
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 14px 16px;
        }
        .sponsor-benefit strong {
            display: block;
            color: #1f2933;
            font-size: 15px;
            margin-bottom: 4px;
        }
        .sponsor-benefit span {
            color: #5f6b76;
            font-size: 13px;
            line-height: 1.45;
        }
        .sponsor-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 12px;
        }
        .sponsor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .sponsor-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid #d9e2ec;
            min-height: 100%;
            overflow: hidden;
        }
        .sponsor-card-accent {
            height: 6px;
        }
        .sponsor-card-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .sponsor-card h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 8px;
        }
        .sponsor-card-meta {
            color: #5f6b76;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .sponsor-card ul {
            margin: 0 0 16px;
            padding: 0 0 0 18px;
            color: #3e4c59;
            font-size: 14px;
            line-height: 1.5;
        }
        .sponsor-card li + li {
            margin-top: 4px;
        }
        .sponsor-card-actions {
            margin-top: auto;
        }
        .sponsor-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgb(0, 143, 245);
            color: #fff;
            border: 0;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 600;
        }
        .sponsor-btn:hover {
            background: rgb(16, 140, 230);
            color: #fff;
        }
        .sponsor-empty {
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 24px;
            color: #5f6b76;
        }
        @media (max-width: 991px) {
            .sponsor-benefits,
            .sponsor-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 767px) {
            .sponsor-intro h1 {
                font-size: 22px;
            }
            .sponsor-benefits,
            .sponsor-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    @include('FrontEnd.Public_Pages.Layouts.PageLoader')
    @include('FrontEnd.Public_Pages.Layouts.NewsButton')

    <header class="header">
        @include('FrontEnd.Public_Pages.Layouts.TopHeader')
        @include('FrontEnd.Public_Pages.Layouts.Header')
    </header>

    <div class="breadcrumbs overlay" style="background-image: url({{ asset('images/BackGround.jpg') }})">
        <div class="container">
            <div class="bread-inner">
                <h2>Sponsorship Packages</h2>
                <ul class="bread-list">
                    <li><a href="{{ route('index') }}">Home</a></li>
                    <li><i class="icofont-simple-right"></i></li>
                    <li class="active">Sponsorship Packages</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="sponsor-page">
        <div class="container">
            <div class="sponsor-intro">
                <h1>SabaSaba sponsorship opportunities</h1>
                <p>
                    Sponsor {{ $event->event_name ?? 'the Dar es Salaam International Trade Fair' }} and place your brand in front of visitors, exhibitors, media, and decision-makers.
                    Choose a package group below to review the available sponsorship packages.
                </p>
            </div>

            <div class="sponsor-benefits">
                <div class="sponsor-benefit">
                    <strong>Brand visibility</strong>
                    <span>Present your organisation to visitors, exhibitors, and media throughout the fair.</span>
                </div>
                <div class="sponsor-benefit">
                    <strong>Networking</strong>
                    <span>Meet customers, partners, and industry stakeholders in one official trade platform.</span>
                </div>
                <div class="sponsor-benefit">
                    <strong>Market insight</strong>
                    <span>Observe market trends and customer interest across sectors at the fairgrounds.</span>
                </div>
                <div class="sponsor-benefit">
                    <strong>National impact</strong>
                    <span>Support trade promotion and economic cooperation through an official TanTrade event.</span>
                </div>
            </div>

            <h2 class="sponsor-section-title">Select a package group</h2>

            @if ($spaceCategories->count())
                <div class="sponsor-grid">
                    @foreach ($spaceCategories as $item)
                        <article class="sponsor-card">
                            <div class="sponsor-card-accent" style="background-color: {{ $item->backgroundColor ?: 'rgb(0, 143, 245)' }};"></div>
                            <div class="sponsor-card-body">
                                <h2>{{ $item->packageGroupName }}</h2>
                                <div class="sponsor-card-meta">
                                    @if ($item->publishedPackageCount > 0)
                                        {{ $item->publishedPackageCount }}
                                        {{ $item->publishedPackageCount === 1 ? 'published package' : 'published packages' }}
                                    @else
                                        Open this group to review package details
                                    @endif
                                </div>
                                @if ($item->benefitLines->count())
                                    <ul>
                                        @foreach ($item->benefitLines->take(6) as $benefit)
                                            <li>{{ $benefit }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="sponsor-card-actions">
                                    <a class="sponsor-btn" href="{{ route('sponsorship_package_list', ['packageId' => $item->packageGroupId]) }}">
                                        View packages <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="sponsor-empty">
                    No sponsorship package groups are published at the moment. Please check again later or contact TanTrade.
                </div>
            @endif
        </div>
    </section>

    @include('FrontEnd.Public_Pages.Layouts.Footer')
</body>

</html>
