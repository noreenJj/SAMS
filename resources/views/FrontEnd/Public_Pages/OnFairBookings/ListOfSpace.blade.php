<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="View available exhibition spaces and open the pavilion floor map to review booth availability.">
    <title>{{ $category->category_name ?? 'Exhibition Space' }} | {{ env('APP_NAME', 'SAMS') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .booking-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
            --sams-available: #1b7a3a;
            --sams-partial: #b26a00;
            --sams-booked: #546e7a;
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
            max-width: 760px;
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
            border-left: 4px solid var(--sams-line);
            padding: 12px 14px;
        }

        .booking-step.is-current {
            border-left-color: var(--sams-blue);
        }

        .booking-step.is-done {
            border-left-color: #90caf9;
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

        .category-switcher,
        .booking-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: #fff;
            border: 1px solid var(--sams-line);
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        .category-switcher .switcher-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--sams-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .category-chip,
        .booking-filter {
            border: 1px solid var(--sams-line);
            background: #fff;
            color: var(--sams-text);
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .category-chip:hover,
        .category-chip:focus,
        .booking-filter.is-active,
        .booking-filter:hover,
        .booking-filter:focus {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            background: #e8f4fe;
            text-decoration: none;
            outline: none;
        }

        .booking-toolbar {
            justify-content: space-between;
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

        .booking-count {
            font-size: 13px;
            color: var(--sams-muted);
            font-weight: 600;
        }

        .space-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 14px;
        }

        .space-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-top: 3px solid var(--sams-available);
            padding: 16px;
            min-height: 100%;
            color: var(--sams-text);
            text-decoration: none;
        }

        .space-card:hover,
        .space-card:focus {
            border-color: var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(0, 143, 245, 0.14);
        }

        .space-card.is-partial {
            border-top-color: #f0ad4e;
        }

        .space-card.is-booked {
            border-top-color: var(--sams-booked);
            background: #f8fafb;
        }

        .space-status {
            display: inline-block;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .space-status.is-available {
            background: #e8f6ee;
            color: var(--sams-available);
        }

        .space-status.is-partial {
            background: #fff6e8;
            color: var(--sams-partial);
        }

        .space-status.is-booked {
            background: #eceff1;
            color: var(--sams-booked);
        }

        .space-name {
            margin: 10px 0 8px;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
        }

        .space-desc {
            margin: 0 0 14px;
            font-size: 14px;
            line-height: 1.5;
            color: var(--sams-muted);
            flex-grow: 1;
        }

        .space-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 14px;
        }

        .space-stat {
            background: var(--sams-soft);
            padding: 8px 10px;
        }

        .space-stat .label {
            display: block;
            font-size: 11px;
            color: var(--sams-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
        }

        .space-stat .value {
            display: block;
            margin-top: 2px;
            font-size: 14px;
            font-weight: 700;
        }

        .space-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 42px;
            background: var(--sams-blue);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .space-card:hover .space-action,
        .space-card:focus .space-action {
            background: var(--sams-blue-dark);
            color: #fff;
        }

        .space-card.is-booked .space-action {
            background: #eceff1;
            color: var(--sams-booked);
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

        .booking-notice {
            display: none;
            margin-bottom: 14px;
            padding: 12px 14px;
            background: #e8f4fe;
            border: 1px solid #b6dcfa;
            color: var(--sams-text);
            font-size: 14px;
        }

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
        $categoryName = $category->category_name ?? 'Exhibition space';
        $spaceCards = [];
        $availableCount = 0;
        $partialCount = 0;
        $bookedCount = 0;

        foreach ($spaces as $data) {
            $bookedBoothCount = 0;
            foreach ($bookedBooths as $booth) {
                if ($booth->pavilionID == $data->pavilionID) {
                    $bookedBoothCount++;
                }
            }

            $bookedPavilionCount = 0;
            foreach ($bookedPavilions as $status) {
                if ($status->pavilionID == $data->pavilionID) {
                    $bookedPavilionCount++;
                }
            }

            $isFullyBooked = false;
            $statusKey = 'available';
            $statusLabel = 'Available';
            $occupancyLabel = 'Available';

            if ($data->numberOfPartitions > 0) {
                $percentBooked = ($bookedBoothCount / $data->numberOfPartitions) * 100;
                if ($data->numberOfPartitions == $bookedBoothCount) {
                    $isFullyBooked = true;
                    $statusKey = 'booked';
                    $statusLabel = 'Booked';
                    $occupancyLabel = 'Booked';
                } elseif ($bookedBoothCount > 0) {
                    $statusKey = 'partial';
                    $statusLabel = 'Partially booked';
                    $occupancyLabel = number_format($percentBooked, 2) . '% booked';
                }
            } elseif ($bookedPavilionCount > 0) {
                $isFullyBooked = true;
                $statusKey = 'booked';
                $statusLabel = 'Booked';
                $occupancyLabel = 'Booked';
            }

            if ($statusKey === 'available') {
                $availableCount++;
            } elseif ($statusKey === 'partial') {
                $partialCount++;
            } else {
                $bookedCount++;
            }

            $spaceCards[] = [
                'data' => $data,
                'bookedBoothCount' => $bookedBoothCount,
                'isFullyBooked' => $isFullyBooked,
                'statusKey' => $statusKey,
                'statusLabel' => $statusLabel,
                'occupancyLabel' => $occupancyLabel,
                'searchText' => strtolower(trim($data->pavilionName . ' ' . ($data->pavilionDescription ?? '') . ' ' . $statusLabel)),
            ];
        }
    @endphp

    <main class="booking-page">
        <div class="booking-wrap">
            <nav class="booking-crumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>/</span>
                <a href="{{ route('exhibition_space_booking.index') }}">Exhibition Space</a>
                <span>/</span>
                <span>{{ $categoryName }}</span>
            </nav>

            <section class="booking-intro">
                <p class="eyebrow">Online booking</p>
                <h1>{{ $categoryName }}</h1>
                <p>{{ $category->category_descriptions ?: 'Open a pavilion to view the same floor map used after login, then sign in to book available booths.' }}</p>
                <div class="booking-meta">
                    @if (!empty($event->event_name))
                        <span>{{ $event->event_name }}</span>
                    @endif
                    @if (!empty($category->cost_one_msq))
                        <span>{{ number_format((float) $category->cost_one_msq, 2) }} {{ $category->type_of_currency }} / m²</span>
                    @endif
                    <span>{{ count($spaceCards) }} {{ \Illuminate\Support\Str::plural('space', count($spaceCards)) }}</span>
                </div>
            </section>

            <div class="booking-steps">
                <div class="booking-step is-done">
                    <span class="step-no">Step 1</span>
                    <strong>Choose a category</strong>
                    <span>The space category is selected.</span>
                </div>
                <div class="booking-step is-current">
                    <span class="step-no">Step 2</span>
                    <strong>Open the floor map</strong>
                    <span>Review pavilion booths on the floor map.</span>
                </div>
                <div class="booking-step">
                    <span class="step-no">Step 3</span>
                    <strong>Sign in to book</strong>
                    <span>Log in to select booths and confirm the booking.</span>
                </div>
            </div>

            @if (!empty($pavilionCategories) && $pavilionCategories->count())
                <div class="category-switcher">
                    <span class="switcher-label">Other categories</span>
                    @foreach ($pavilionCategories as $otherCategory)
                        <a href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $otherCategory->category_id]) }}"
                           class="category-chip">
                            {{ $otherCategory->category_name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="booking-notice" id="bookedSpaceNotice" role="status"></div>

            @if (count($spaceCards) === 0)
                <div class="empty-state">
                    <h2>No spaces registered</h2>
                    <p>No spaces are registered under this category. Please explore other categories to find available exhibition spaces.</p>
                </div>
            @else
                <div class="booking-toolbar">
                    <div class="booking-search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="search" id="bookingSpaceSearch" placeholder="Search spaces" autocomplete="off">
                    </div>

                    <div class="booking-filters" id="bookingSpaceFilters">
                        <button type="button" class="booking-filter is-active" data-status="all">All</button>
                        <button type="button" class="booking-filter" data-status="available">Available ({{ $availableCount }})</button>
                        <button type="button" class="booking-filter" data-status="partial">Partial ({{ $partialCount }})</button>
                        <button type="button" class="booking-filter" data-status="booked">Booked ({{ $bookedCount }})</button>
                    </div>

                    <div class="booking-count" id="bookingSpaceCount">
                        {{ count($spaceCards) }} {{ \Illuminate\Support\Str::plural('space', count($spaceCards)) }}
                    </div>
                </div>

                <div class="space-grid" id="bookingSpaceGrid">
                    @foreach ($spaceCards as $card)
                        @php $data = $card['data']; @endphp
                        <a href="{{ $card['isFullyBooked'] ? '#' : route('exhibition_space_booking.edit', ['exhibition_space_booking' => $data->pavilionID]) }}"
                           class="space-card {{ $card['statusKey'] === 'partial' ? 'is-partial' : '' }} {{ $card['statusKey'] === 'booked' ? 'is-booked' : '' }} {{ $card['isFullyBooked'] ? 'js-booked-space' : '' }}"
                           data-status="{{ $card['statusKey'] }}"
                           data-search="{{ $card['searchText'] }}"
                           @if ($card['isFullyBooked']) data-space-name="{{ $data->pavilionName }}" @endif>
                            <span class="space-status is-{{ $card['statusKey'] }}">{{ $card['statusLabel'] }}</span>
                            <h2 class="space-name">{{ $data->pavilionName }}</h2>
                            <p class="space-desc">
                                {{ $data->pavilionDescription ?: 'Open this space to review the floor map and booth availability.' }}
                            </p>
                            <div class="space-stats">
                                <div class="space-stat">
                                    <span class="label">Size</span>
                                    <span class="value">{{ number_format((float) $data->pavilion_size, 2) }} m²</span>
                                </div>
                                <div class="space-stat">
                                    <span class="label">{{ $data->numberOfPartitions > 0 ? 'Booths' : 'Booking' }}</span>
                                    <span class="value">
                                        @if ($data->numberOfPartitions > 0)
                                            {{ $card['bookedBoothCount'] }}/{{ $data->numberOfPartitions }}
                                        @else
                                            {{ $card['occupancyLabel'] }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <span class="space-action">
                                {{ $card['isFullyBooked'] ? 'Already booked' : ($data->numberOfPartitions > 0 ? 'View floor map' : 'View space') }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="no-results" id="bookingSpaceEmpty">
                    <h2>No matching spaces</h2>
                    <p>Try a different search term or status filter.</p>
                </div>
            @endif
        </div>
    </main>

    @include('FrontEnd.Public_Pages.Layouts.Footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var notice = document.getElementById('bookedSpaceNotice');
            document.querySelectorAll('.js-booked-space').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    var spaceName = link.getAttribute('data-space-name') || 'This space';
                    if (notice) {
                        notice.style.display = 'block';
                        notice.textContent = spaceName + ' is already booked.';
                    }
                });
            });

            var searchInput = document.getElementById('bookingSpaceSearch');
            var grid = document.getElementById('bookingSpaceGrid');
            var emptyState = document.getElementById('bookingSpaceEmpty');
            var countLabel = document.getElementById('bookingSpaceCount');
            var filterWrap = document.getElementById('bookingSpaceFilters');
            if (!searchInput || !grid) {
                return;
            }

            var cards = Array.prototype.slice.call(grid.querySelectorAll('.space-card'));
            var activeStatus = 'all';

            function applyFilters() {
                var query = (searchInput.value || '').toLowerCase().trim();
                var visible = 0;
                cards.forEach(function (card) {
                    var matchesStatus = activeStatus === 'all' || card.getAttribute('data-status') === activeStatus;
                    var matchesSearch = !query || (card.getAttribute('data-search') || '').indexOf(query) !== -1;
                    var show = matchesStatus && matchesSearch;
                    card.style.display = show ? '' : 'none';
                    if (show) {
                        visible += 1;
                    }
                });
                if (countLabel) {
                    countLabel.textContent = visible + (visible === 1 ? ' space' : ' spaces');
                }
                if (emptyState) {
                    emptyState.style.display = visible === 0 ? 'block' : 'none';
                }
            }

            searchInput.addEventListener('input', applyFilters);
            if (filterWrap) {
                filterWrap.addEventListener('click', function (event) {
                    var button = event.target.closest('.booking-filter');
                    if (!button) {
                        return;
                    }
                    activeStatus = button.getAttribute('data-status') || 'all';
                    Array.prototype.forEach.call(filterWrap.querySelectorAll('.booking-filter'), function (item) {
                        item.classList.toggle('is-active', item === button);
                    });
                    applyFilters();
                });
            }
        });
    </script>
</body>
</html>
