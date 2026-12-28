<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Browse exhibition space categories and book a pavilion, booth, or open space for the Dar es Salaam International Trade Fair.">
    <title>Book Exhibition Space | {{ env('APP_NAME', 'SAMS') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .booking-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
            background: var(--sams-soft);
            padding: 20px 0 36px;
            color: var(--sams-text);
        }

        .booking-wrap {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .booking-crumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
            font-size: 13px;
            color: var(--sams-muted);
        }

        .booking-crumb a {
            color: var(--sams-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .booking-intro {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-top: 4px solid var(--sams-blue);
            padding: 20px 22px;
            margin-bottom: 14px;
        }

        .booking-intro .eyebrow {
            margin: 0 0 6px;
            color: var(--sams-blue);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .booking-intro h1 {
            margin: 0 0 8px;
            font-size: 28px;
            line-height: 1.25;
            font-weight: 700;
            color: var(--sams-text);
        }

        .booking-intro p {
            margin: 0;
            max-width: 720px;
            color: var(--sams-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .booking-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .booking-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid var(--sams-line);
            background: var(--sams-soft);
            font-size: 12px;
            font-weight: 600;
            color: var(--sams-text);
        }

        .booking-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 14px;
        }

        .booking-step {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-left: 4px solid var(--sams-blue);
            padding: 12px 14px;
        }

        .booking-step .step-no {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--sams-blue);
            margin-bottom: 4px;
        }

        .booking-step strong {
            display: block;
            font-size: 14px;
        }

        .booking-step span {
            display: block;
            margin-top: 2px;
            font-size: 13px;
            color: var(--sams-muted);
            line-height: 1.4;
        }

        .booking-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid var(--sams-line);
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        .booking-search {
            position: relative;
            flex: 1 1 240px;
            max-width: 420px;
        }

        .booking-search i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sams-muted);
        }

        .booking-search input {
            width: 100%;
            height: 40px;
            padding: 6px 12px 6px 32px;
            border: 1px solid var(--sams-line);
            font-size: 14px;
        }

        .booking-search input:focus {
            outline: none;
            border-color: var(--sams-blue);
            box-shadow: 0 0 0 3px rgba(0, 143, 245, 0.15);
        }

        .booking-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .booking-filter {
            border: 1px solid var(--sams-line);
            background: #fff;
            color: var(--sams-text);
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .booking-filter.is-active,
        .booking-filter:hover,
        .booking-filter:focus {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            background: #e8f4fe;
            outline: none;
        }

        .booking-count {
            font-size: 13px;
            color: var(--sams-muted);
            font-weight: 600;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 14px;
        }

        .category-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-top: 3px solid var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            min-height: 100%;
        }

        .category-card:hover,
        .category-card:focus {
            border-color: var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(0, 143, 245, 0.14);
        }

        .category-media {
            height: 120px;
            background: var(--sams-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .category-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .category-media i {
            font-size: 32px;
            color: var(--sams-blue);
        }

        .category-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 16px;
        }

        .category-top {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .category-currency {
            display: inline-block;
            padding: 3px 8px;
            background: var(--sams-soft);
            color: var(--sams-blue-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .category-name {
            margin: 0 0 8px;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
        }

        .category-desc {
            margin: 0 0 14px;
            font-size: 14px;
            line-height: 1.5;
            color: var(--sams-muted);
            flex-grow: 1;
        }

        .category-price {
            margin-bottom: 12px;
        }

        .category-price .label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--sams-muted);
        }

        .category-price .value {
            display: block;
            margin-top: 2px;
            font-size: 18px;
            font-weight: 700;
            color: var(--sams-text);
        }

        .category-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            min-height: 42px;
            background: var(--sams-blue);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .category-card:hover .category-action,
        .category-card:focus .category-action {
            background: var(--sams-blue-dark);
            color: #fff;
        }

        .empty-state,
        .no-results {
            background: #fff;
            border: 1px solid var(--sams-line);
            padding: 28px 20px;
            text-align: center;
            color: var(--sams-muted);
        }

        .empty-state h2,
        .no-results h2 {
            margin: 0 0 8px;
            font-size: 18px;
            color: var(--sams-text);
        }

        .no-results { display: none; }

        @media (max-width: 767px) {
            .booking-intro h1 { font-size: 24px; }
            .booking-steps { grid-template-columns: 1fr; }
            .booking-search { max-width: none; }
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

    @php
        $eventName = optional($spaceCategories->first())->event_name;
        $currencies = $spaceCategories->pluck('type_of_currency')->filter()->unique()->values();
    @endphp

    <main class="booking-page">
        <div class="booking-wrap">
            <nav class="booking-crumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>/</span>
                <span>Exhibition Space</span>
            </nav>

            <section class="booking-intro">
                <p class="eyebrow">Online booking</p>
                <h1>Book exhibition space</h1>
                <p>Choose a space category to see available pavilions, booths, and open plots for the active exhibition.</p>
                <div class="booking-meta">
                    @if ($eventName)
                        <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $eventName }}</span>
                    @endif
                    <span><i class="fa fa-th-large" aria-hidden="true"></i> {{ $spaceCategories->count() }} {{ \Illuminate\Support\Str::plural('category', $spaceCategories->count()) }}</span>
                    <span><i class="fa fa-info-circle" aria-hidden="true"></i> Prices shown per square metre</span>
                </div>
            </section>

            <section class="booking-steps" aria-label="How to book">
                <div class="booking-step">
                    <span class="step-no">Step 1</span>
                    <strong>Choose a category</strong>
                    <span>Compare local, international, and restaurant spaces.</span>
                </div>
                <div class="booking-step">
                    <span class="step-no">Step 2</span>
                    <strong>Select a space</strong>
                    <span>Open the category to view available pavilions or booths.</span>
                </div>
                <div class="booking-step">
                    <span class="step-no">Step 3</span>
                    <strong>Login and confirm</strong>
                    <span>Sign in to complete the booking and follow the invoice.</span>
                </div>
            </section>

            @if ($spaceCategories->count() > 0)
                <div class="booking-toolbar">
                    <div class="booking-search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="search" id="categorySearch" placeholder="Search space categories" autocomplete="off" aria-label="Search space categories">
                    </div>
                    <div class="booking-filters" role="group" aria-label="Filter by currency">
                        <button type="button" class="booking-filter is-active" data-currency="all">All</button>
                        @foreach ($currencies as $currency)
                            <button type="button" class="booking-filter" data-currency="{{ $currency }}">{{ $currency }}</button>
                        @endforeach
                    </div>
                    <div class="booking-count" id="categoryCount">{{ $spaceCategories->count() }} shown</div>
                </div>

                <div class="category-grid" id="categoryGrid">
                    @foreach ($spaceCategories as $category)
                        @php
                            $icon = $category->category_icon;
                            $isImage = is_string($icon) && (preg_match('/^https?:\/\//i', $icon) || preg_match('/\.(png|jpe?g|gif|webp|svg)$/i', $icon));
                            $iconClass = (!$isImage && is_string($icon) && strpos($icon, 'icon-') === 0) ? $icon : 'icon-office';
                            $price = (float) $category->cost_one_msq;
                            $searchText = strtolower(trim($category->category_name . ' ' . $category->category_descriptions . ' ' . $category->type_of_currency));
                        @endphp
                        <a class="category-card"
                           href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $category->category_id]) }}"
                           data-currency="{{ $category->type_of_currency }}"
                           data-search="{{ $searchText }}">
                            <div class="category-media">
                                @if ($isImage)
                                    <img src="{{ $icon }}" alt="" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                    <i class="icon-office" style="display:none;" aria-hidden="true"></i>
                                @else
                                    <i class="{{ $iconClass }}" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="category-body">
                                <div class="category-top">
                                    <span class="category-currency">{{ $category->type_of_currency }}</span>
                                </div>
                                <h2 class="category-name">{{ $category->category_name }}</h2>
                                <p class="category-desc">{{ \Illuminate\Support\Str::limit($category->category_descriptions, 140) }}</p>
                                <div class="category-price">
                                    <span class="label">Price</span>
                                    <span class="value">
                                        @if ($price > 0)
                                            {{ number_format($price, 2) }} {{ $category->type_of_currency }} / M&sup2;
                                        @else
                                            Price on request
                                        @endif
                                    </span>
                                </div>
                                <span class="category-action">View available spaces <i class="fa fa-angle-right" aria-hidden="true"></i></span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="no-results" id="categoryEmpty">
                    <h2>No matching categories</h2>
                    <p>Try another search term or currency filter.</p>
                </div>
            @else
                <div class="empty-state">
                    <h2>No space categories available</h2>
                    <p>Exhibition spaces for the active event will appear here when booking is open.</p>
                </div>
            @endif
        </div>
    </main>

    @include('FrontEnd.Public_Pages.Layouts.Footer')

    <script>
        (function () {
            var search = document.getElementById('categorySearch');
            var grid = document.getElementById('categoryGrid');
            var empty = document.getElementById('categoryEmpty');
            var count = document.getElementById('categoryCount');
            var filters = document.querySelectorAll('.booking-filter');
            if (!search || !grid) {
                return;
            }

            var activeCurrency = 'all';

            function applyFilters() {
                var query = (search.value || '').toLowerCase().trim();
                var visible = 0;
                grid.querySelectorAll('.category-card').forEach(function (card) {
                    var matchesCurrency = activeCurrency === 'all' || card.getAttribute('data-currency') === activeCurrency;
                    var matchesSearch = !query || (card.getAttribute('data-search') || '').indexOf(query) !== -1;
                    var show = matchesCurrency && matchesSearch;
                    card.style.display = show ? 'flex' : 'none';
                    if (show) {
                        visible += 1;
                    }
                });
                count.textContent = visible + ' shown';
                empty.style.display = visible ? 'none' : 'block';
            }

            search.addEventListener('input', applyFilters);
            filters.forEach(function (button) {
                button.addEventListener('click', function () {
                    filters.forEach(function (item) { item.classList.remove('is-active'); });
                    button.classList.add('is-active');
                    activeCurrency = button.getAttribute('data-currency');
                    applyFilters();
                });
            });
        })();
    </script>
</body>
</html>
