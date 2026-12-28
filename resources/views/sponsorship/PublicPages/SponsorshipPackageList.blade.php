<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $spaceCategories->packageGroupName }} | {{ env('APP_NAME') }}</title>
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
        .sponsor-intro p,
        .sponsor-intro li {
            color: #5f6b76;
            line-height: 1.55;
        }
        .sponsor-intro ul {
            margin: 10px 0 0;
            padding-left: 18px;
        }
        .sponsor-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 12px;
        }
        .sponsor-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        .sponsor-card {
            background: #fff;
            border: 1px solid #d9e2ec;
            display: flex;
            flex-direction: column;
            min-height: 100%;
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
            font-size: 17px;
            font-weight: 700;
            color: #1f2933;
            margin: 0 0 8px;
        }
        .sponsor-amount {
            color: rgb(0, 143, 245);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .sponsor-card p {
            color: #5f6b76;
            font-size: 14px;
            line-height: 1.5;
            margin: 0 0 16px;
        }
        .sponsor-card-actions {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .sponsor-btn,
        .sponsor-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 600;
        }
        .sponsor-btn {
            background: rgb(0, 143, 245);
            color: #fff;
        }
        .sponsor-btn:hover {
            background: rgb(16, 140, 230);
            color: #fff;
        }
        .sponsor-btn-secondary {
            background: #fff;
            color: rgb(0, 143, 245);
            border: 1px solid rgb(0, 143, 245);
        }
        .sponsor-empty {
            background: #fff;
            border: 1px solid #d9e2ec;
            padding: 24px;
            color: #5f6b76;
        }
        @media (max-width: 991px) {
            .sponsor-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 767px) {
            .sponsor-intro h1 {
                font-size: 22px;
            }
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
                <h2>{{ $spaceCategories->packageGroupName }}</h2>
                <ul class="bread-list">
                    <li><a href="{{ route('index') }}">Home</a></li>
                    <li><i class="icofont-simple-right"></i></li>
                    <li><a href="{{ route('sponsorship_package_groups') }}">Sponsorship Packages</a></li>
                    <li><i class="icofont-simple-right"></i></li>
                    <li class="active">{{ $spaceCategories->packageGroupName }}</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="sponsor-page">
        <div class="container">
            <div class="sponsor-intro">
                <h1>{{ $spaceCategories->packageGroupName }}</h1>
                <p>
                    Review the packages in this group for {{ $event->event_name ?? 'the Dar es Salaam International Trade Fair' }}.
                    Sign in to continue with a sponsorship booking.
                </p>
                @if ($spaceCategories->benefitLines->count())
                    <ul>
                        @foreach ($spaceCategories->benefitLines as $benefit)
                            <li>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <h2 class="sponsor-section-title">Available packages</h2>

            @if ($packages->count())
                <div class="sponsor-grid">
                    @foreach ($packages as $item)
                        <article class="sponsor-card">
                            <div class="sponsor-card-accent" style="background-color: {{ $spaceCategories->backgroundColor ?: 'rgb(0, 143, 245)' }};"></div>
                            <div class="sponsor-card-body">
                                <h2>{{ $item->package_name }}</h2>
                                @if ($item->package_amount)
                                    <div class="sponsor-amount">{{ number_format($item->package_amount) }} {{ $item->type_of_currency }}</div>
                                @endif
                                <p>{{ $item->package_description ?: 'Package details will be confirmed during booking.' }}</p>
                                <div class="sponsor-card-actions">
                                    <a class="sponsor-btn" href="{{ route('book-packages.edit', ['book_package' => $spaceCategories->packageGroupId]) }}">
                                        Book package <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="sponsor-empty">
                    No published packages are available in this group yet.
                    <div class="sponsor-card-actions" style="margin-top: 14px;">
                        <a class="sponsor-btn-secondary" href="{{ route('sponsorship_package_groups') }}">Back to package groups</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('FrontEnd.Public_Pages.Layouts.Footer')
</body>

</html>
