<x-app-layout>
    <title>{{ env('APP_NAME') }} | Space Booking</title>

    <style>
        .booking-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
        }

        .booking-page .page-header {
            margin-bottom: 0;
        }

        .booking-hero {
            background: var(--sams-blue);
            color: #fff;
            padding: 22px 24px;
            margin-bottom: 16px;
            border-radius: 4px;
        }

        .booking-hero .eyebrow {
            margin: 0 0 6px;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.92;
        }

        .booking-hero h1 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            color: #fff;
        }

        .booking-hero p {
            margin: 0;
            font-size: 14px;
            line-height: 1.5;
            max-width: 720px;
            opacity: 0.95;
        }

        .booking-hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .booking-hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .booking-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .booking-step {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-left: 4px solid var(--sams-blue);
            border-radius: 4px;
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
            color: var(--sams-text);
        }

        .booking-step span {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: var(--sams-muted);
        }

        .booking-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 12px 14px;
            margin-bottom: 16px;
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
            height: 36px;
            padding: 6px 12px 6px 32px;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            font-size: 13px;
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
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .booking-filter.is-active,
        .booking-filter:hover {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            background: var(--sams-soft);
        }

        .booking-count {
            font-size: 12px;
            color: var(--sams-muted);
            font-weight: 600;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 14px;
        }

        .category-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-top: 3px solid var(--sams-blue);
            border-radius: 4px;
            padding: 16px;
            min-height: 100%;
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
        }

        .category-card:hover,
        .category-card:focus {
            border-color: var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 143, 245, 0.16);
        }

        .category-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .category-icon {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            background: var(--sams-soft);
            color: var(--sams-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .category-type {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--sams-soft);
            color: var(--sams-blue-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .category-name {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--sams-text);
        }

        .category-desc {
            margin: 0 0 14px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--sams-muted);
            flex-grow: 1;
        }

        .category-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 14px;
        }

        .category-stat {
            background: var(--sams-soft);
            border-radius: 4px;
            padding: 8px 10px;
        }

        .category-stat .label {
            display: block;
            font-size: 11px;
            color: var(--sams-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
        }

        .category-stat .value {
            display: block;
            margin-top: 2px;
            font-size: 14px;
            font-weight: 700;
            color: var(--sams-text);
        }

        .category-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 8px 12px;
            border-radius: 4px;
            background: var(--sams-blue);
            color: #fff;
            font-size: 13px;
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
            border-radius: 4px;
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

        .empty-state p,
        .no-results p {
            margin: 0;
            font-size: 14px;
        }

        .no-results {
            display: none;
            margin-top: 4px;
        }

        @media (max-width: 767px) {
            .booking-hero {
                padding: 18px 16px;
            }

            .booking-hero h1 {
                font-size: 20px;
            }

            .booking-steps {
                grid-template-columns: 1fr;
            }

            .booking-search {
                max-width: none;
            }
        }
    </style>

    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>

        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li>
                    <a href="{{ route('dashboard') }}">
                        <i class="icon-home position-left"></i> Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('booking.index') }}">Space Booking</a>
                </li>
                <li class="active">Choose a category</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content booking-page">
        @php
            $eventName = optional($event)->event_name;
            $eventStart = optional($event)->event_start_date;
            $eventEnd = optional($event)->event_end_date;
            $eventLocation = optional($event)->event_location;
            $categoryTypes = $space_categories->pluck('categoryType')->filter()->unique()->values();
        @endphp

        <div class="booking-hero">
            <p class="eyebrow">Exhibition space booking</p>
            <h1>{{ $eventName ?: 'No active exhibition event' }}</h1>
            <p>Choose a space category to view available pavilions, halls, and plots for this event.</p>
            @if ($event)
                <div class="booking-hero-meta">
                    @if ($eventStart && $eventEnd)
                        <span>
                            <i class="icon-calendar"></i>
                            {{ date('d M Y', strtotime($eventStart)) }} – {{ date('d M Y', strtotime($eventEnd)) }}
                        </span>
                    @endif
                    @if ($eventLocation)
                        <span>
                            <i class="icon-location4"></i>
                            {{ $eventLocation }}
                        </span>
                    @endif
                    <span>
                        <i class="icon-grid"></i>
                        {{ $space_categories->count() }} {{ \Illuminate\Support\Str::plural('category', $space_categories->count()) }}
                    </span>
                </div>
            @endif
        </div>

        <div class="booking-steps">
            <div class="booking-step">
                <span class="step-no">Step 1</span>
                <strong>Choose a category</strong>
                <span>Select the type of exhibition space you need.</span>
            </div>
            <div class="booking-step">
                <span class="step-no">Step 2</span>
                <strong>Select a space</strong>
                <span>Open an available pavilion, hall, or plot.</span>
            </div>
            <div class="booking-step">
                <span class="step-no">Step 3</span>
                <strong>Confirm booking</strong>
                <span>Choose the company and confirm the selected space.</span>
            </div>
        </div>

        @if (!$event)
            <div class="empty-state">
                <h2>Booking is not open</h2>
                <p>There is no active exhibition event at the moment. Please check again when the next event is published.</p>
            </div>
        @elseif ($space_categories->count() === 0)
            <div class="empty-state">
                <h2>No space categories available</h2>
                <p>No space categories are registered for this event, or your account cannot book the available categories.</p>
            </div>
        @else
            <div class="booking-toolbar">
                <div class="booking-search">
                    <i class="icon-search4"></i>
                    <input type="search" id="bookingCategorySearch" placeholder="Search categories" autocomplete="off">
                </div>

                @if ($categoryTypes->count() > 1)
                    <div class="booking-filters" id="bookingCategoryFilters">
                        <button type="button" class="booking-filter is-active" data-type="all">All</button>
                        @foreach ($categoryTypes as $type)
                            <button type="button" class="booking-filter" data-type="{{ $type }}">{{ $type }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="booking-count" id="bookingCategoryCount">
                    {{ $space_categories->count() }} {{ \Illuminate\Support\Str::plural('category', $space_categories->count()) }}
                </div>
            </div>

            <div class="category-grid" id="bookingCategoryGrid">
                @foreach ($space_categories as $item)
                    @php
                        $spaceCount = (int) ($item->space_count ?? 0);
                        $availableCount = (int) ($item->available_count ?? 0);
                        $rate = $item->cost_one_msq !== null && $item->cost_one_msq !== ''
                            ? number_format((float) $item->cost_one_msq, 2) . ' ' . ($item->type_of_currency ?: '')
                            : 'Rate on request';
                        $searchText = strtolower(trim($item->category_name . ' ' . $item->categoryType . ' ' . $item->category_descriptions));
                    @endphp
                    <a href="{{ route('event-booking-spaces.show', ['event_booking_space' => $item->category_id]) }}"
                       class="category-card"
                       data-type="{{ $item->categoryType }}"
                       data-search="{{ $searchText }}">
                        <div class="category-card-top">
                            <div class="category-icon">
                                <i class="{{ $item->category_icon ?: 'icon-home' }}"></i>
                            </div>
                            <span class="category-type">{{ $item->categoryType }}</span>
                        </div>
                        <h2 class="category-name">{{ $item->category_name }}</h2>
                        <p class="category-desc">
                            {{ $item->category_descriptions ?: 'View spaces registered under this category and continue with booking.' }}
                        </p>
                        <div class="category-stats">
                            <div class="category-stat">
                                <span class="label">Spaces</span>
                                <span class="value">{{ $spaceCount }}</span>
                            </div>
                            <div class="category-stat">
                                <span class="label">Available</span>
                                <span class="value">{{ $availableCount }}</span>
                            </div>
                            <div class="category-stat" style="grid-column: 1 / -1;">
                                <span class="label">Rate per m²</span>
                                <span class="value">{{ $rate }}</span>
                            </div>
                        </div>
                        <span class="category-action">View spaces</span>
                    </a>
                @endforeach
            </div>

            <div class="no-results" id="bookingCategoryEmpty">
                <h2>No matching categories</h2>
                <p>Try a different search term or category type.</p>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var searchInput = document.getElementById('bookingCategorySearch');
            var grid = document.getElementById('bookingCategoryGrid');
            var emptyState = document.getElementById('bookingCategoryEmpty');
            var countLabel = document.getElementById('bookingCategoryCount');
            var filterWrap = document.getElementById('bookingCategoryFilters');

            if (!searchInput || !grid) {
                return;
            }

            var cards = Array.prototype.slice.call(grid.querySelectorAll('.category-card'));
            var activeType = 'all';

            function applyFilters() {
                var query = (searchInput.value || '').toLowerCase().trim();
                var visible = 0;

                cards.forEach(function (card) {
                    var matchesType = activeType === 'all' || card.getAttribute('data-type') === activeType;
                    var matchesSearch = !query || (card.getAttribute('data-search') || '').indexOf(query) !== -1;
                    var show = matchesType && matchesSearch;
                    card.style.display = show ? '' : 'none';
                    if (show) {
                        visible += 1;
                    }
                });

                if (countLabel) {
                    countLabel.textContent = visible + (visible === 1 ? ' category' : ' categories');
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

                    activeType = button.getAttribute('data-type') || 'all';
                    Array.prototype.forEach.call(filterWrap.querySelectorAll('.booking-filter'), function (item) {
                        item.classList.toggle('is-active', item === button);
                    });
                    applyFilters();
                });
            }
        });
    </script>
</x-app-layout>
