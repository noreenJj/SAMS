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
            --sams-available: #1b7a3a;
            --sams-partial: #b26a00;
            --sams-booked: #546e7a;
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
            max-width: 760px;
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
            border-left: 4px solid var(--sams-line);
            border-radius: 4px;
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
            color: var(--sams-text);
        }

        .booking-step span {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: var(--sams-muted);
        }

        .booking-toolbar,
        .category-switcher {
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

        .category-switcher {
            justify-content: flex-start;
        }

        .category-switcher .switcher-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--sams-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-right: 4px;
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

        .booking-filter,
        .category-chip {
            border: 1px solid var(--sams-line);
            background: #fff;
            color: var(--sams-text);
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .booking-filter.is-active,
        .booking-filter:hover,
        .category-chip:hover,
        .category-chip:focus {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            background: var(--sams-soft);
            text-decoration: none;
        }

        .booking-count {
            font-size: 12px;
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
            border-radius: 4px;
            padding: 16px;
            min-height: 100%;
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
        }

        .space-card:hover,
        .space-card:focus {
            border-color: var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 143, 245, 0.16);
        }

        .space-card.is-partial {
            border-top-color: #f0ad4e;
        }

        .space-card.is-booked {
            border-top-color: var(--sams-booked);
            background: #f8fafb;
        }

        .space-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .space-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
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
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--sams-text);
        }

        .space-desc {
            margin: 0 0 14px;
            font-size: 13px;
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
            border-radius: 4px;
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
            color: var(--sams-text);
        }

        .space-action {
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
                <li class="active">{{ optional($spaceCategory)->category_name ?: 'Select a space' }}</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content booking-page">
        @php
            $categoryName = optional($spaceCategory)->category_name ?: optional($spaces->first())->category_name ?: 'this category';
            $categoryType = optional($spaceCategory)->categoryType;
            $categoryRate = optional($spaceCategory)->cost_one_msq;
            $categoryCurrency = optional($spaceCategory)->type_of_currency;
            $eventName = optional($event)->event_name;
            $eventStart = optional($event)->event_start_date;
            $eventEnd = optional($event)->event_end_date;
            $eventLocation = optional($event)->event_location;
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
                        $statusLabel = 'Fully booked';
                        $occupancyLabel = 'Booked';
                    } elseif ($bookedBoothCount > 0) {
                        $statusKey = 'partial';
                        $statusLabel = 'Partially booked';
                        $occupancyLabel = number_format($percentBooked, 2) . '% booked';
                    } else {
                        $occupancyLabel = 'Available';
                    }
                } else {
                    if ($bookedPavilionCount > 0) {
                        $isFullyBooked = true;
                        $statusKey = 'booked';
                        $statusLabel = 'Fully booked';
                        $occupancyLabel = 'Booked';
                    }
                }

                if ($statusKey === 'available') {
                    $availableCount++;
                } elseif ($statusKey === 'partial') {
                    $partialCount++;
                } else {
                    $bookedCount++;
                }

                $bookingInfo = !empty($canViewBookedSpaceDetails)
                    ? ($bookedSpaceDetails[$data->pavilionID] ?? null)
                    : null;
                $invoiceStatus = $bookingInfo->advice_note_status ?? '';
                $invoiceStatusLabel = $invoiceStatus !== ''
                    ? ucwords(strtolower(str_replace('_', ' ', $invoiceStatus)))
                    : '';

                $spaceCards[] = [
                    'data' => $data,
                    'bookedBoothCount' => $bookedBoothCount,
                    'isFullyBooked' => $isFullyBooked,
                    'statusKey' => $statusKey,
                    'statusLabel' => $statusLabel,
                    'occupancyLabel' => $occupancyLabel,
                    'bookingInfo' => $bookingInfo,
                    'invoiceStatusLabel' => $invoiceStatusLabel,
                    'searchText' => strtolower(trim($data->pavilionName . ' ' . ($data->pavilionDescription ?? '') . ' ' . $statusLabel)),
                ];
            }
        @endphp

        <div class="booking-hero">
            <p class="eyebrow">Exhibition space booking</p>
            <h1>{{ $categoryName }}</h1>
            <p>
                {{ optional($spaceCategory)->category_descriptions ?: 'Select an available pavilion, hall, or plot to continue with booking.' }}
            </p>
            <div class="booking-hero-meta">
                @if ($eventName)
                    <span><i class="icon-calendar"></i> {{ $eventName }}</span>
                @endif
                @if ($eventStart && $eventEnd)
                    <span>{{ date('d M Y', strtotime($eventStart)) }} – {{ date('d M Y', strtotime($eventEnd)) }}</span>
                @endif
                @if ($eventLocation)
                    <span><i class="icon-location4"></i> {{ $eventLocation }}</span>
                @endif
                @if ($categoryType)
                    <span>{{ $categoryType }}</span>
                @endif
                @if ($categoryRate !== null && $categoryRate !== '')
                    <span>{{ number_format((float) $categoryRate, 2) }} {{ $categoryCurrency }} / m²</span>
                @endif
                <span>{{ count($spaceCards) }} {{ \Illuminate\Support\Str::plural('space', count($spaceCards)) }}</span>
            </div>
        </div>

        <div class="booking-steps">
            <div class="booking-step is-done">
                <span class="step-no">Step 1</span>
                <strong>Choose a category</strong>
                <span>The space category is selected.</span>
            </div>
            <div class="booking-step is-current">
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

        @if ($pavilionCategories->count())
            <div class="category-switcher">
                <span class="switcher-label">Other categories</span>
                @foreach ($pavilionCategories as $category)
                    <a href="{{ route('event-booking-spaces.show', ['event_booking_space' => $category->category_id]) }}"
                       class="category-chip">
                        {{ $category->category_name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if (count($spaceCards) === 0)
            <div class="empty-state">
                <h2>No spaces registered</h2>
                <p>No spaces are registered under this category. Please explore other categories to find available exhibition spaces.</p>
            </div>
        @else
            <div class="booking-toolbar">
                <div class="booking-search">
                    <i class="icon-search4"></i>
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
                    @php
                        $data = $card['data'];
                        $bookingInfo = $card['bookingInfo'];
                    @endphp
                    <a href="@if ($card['isFullyBooked'])
                                #
                            @else
                                {{ route('booking.show', ['booking' => $data->pavilionID]) }}
                            @endif"
                       class="space-card {{ $card['statusKey'] === 'partial' ? 'is-partial' : '' }} {{ $card['statusKey'] === 'booked' ? 'is-booked' : '' }} {{ $card['isFullyBooked'] ? 'js-booked-space' : '' }}"
                       data-status="{{ $card['statusKey'] }}"
                       data-search="{{ $card['searchText'] }}"
                       title="{{ $data->pavilionDescription }}"
                       @if ($card['isFullyBooked'])
                           data-space-name="{{ $data->pavilionName }}"
                           data-space-size="{{ number_format($data->pavilion_size, 2) }}"
                           @if (!empty($canViewBookedSpaceDetails))
                           data-company-name="{{ $bookingInfo->companyName ?? '' }}"
                           data-invoice-id="{{ $bookingInfo->advice_note_id ?? '' }}"
                           data-invoice-status="{{ $card['invoiceStatusLabel'] }}"
                           data-is-staff="1"
                           @endif
                       @endif>
                        <div class="space-card-top">
                            <span class="space-status is-{{ $card['statusKey'] }}">{{ $card['statusLabel'] }}</span>
                        </div>
                        <h2 class="space-name">{{ $data->pavilionName }}</h2>
                        <p class="space-desc">
                            {{ $data->pavilionDescription ?: 'Open this space to review availability and continue with booking.' }}
                        </p>
                        <div class="space-stats">
                            <div class="space-stat">
                                <span class="label">Size</span>
                                <span class="value">{{ number_format($data->pavilion_size, 2) }} m²</span>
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
                            {{ $card['isFullyBooked'] ? 'View booking status' : 'Open space' }}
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-booked-space').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();

                    var spaceName = link.getAttribute('data-space-name') || 'This space';
                    var isStaff = link.getAttribute('data-is-staff') === '1';
                    var message = spaceName + ' is already booked.';

                    if (isStaff) {
                        var spaceSize = link.getAttribute('data-space-size') || '';
                        var companyName = link.getAttribute('data-company-name') || '';
                        var invoiceId = link.getAttribute('data-invoice-id') || '';
                        var invoiceStatus = link.getAttribute('data-invoice-status') || '';

                        if (spaceSize) {
                            message = spaceName + ' is already booked (' + spaceSize + ' m²).';
                        }

                        if (companyName) {
                            message += ' Booked by ' + companyName + '.';
                        }

                        if (invoiceId) {
                            message += ' Invoice ' + invoiceId;
                            if (invoiceStatus) {
                                message += ' is ' + invoiceStatus;
                            }
                            message += '.';
                        }
                    }

                    if (window.samsToast) {
                        window.samsToast('info', message);
                    } else {
                        alert(message);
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
</x-app-layout>
