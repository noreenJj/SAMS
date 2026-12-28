<x-app-layout>
    <title>{{ env('APP_NAME') }} | Sponsorship Booking</title>

    <style>
        .sponsor-booking-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
        }

        .sponsor-hero {
            background: var(--sams-blue);
            color: #fff;
            padding: 22px 24px;
            margin-bottom: 16px;
            border-radius: 4px;
        }

        .sponsor-hero .eyebrow {
            margin: 0 0 6px;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0.92;
        }

        .sponsor-hero h1 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            color: #fff;
        }

        .sponsor-hero p {
            margin: 0;
            font-size: 14px;
            line-height: 1.5;
            max-width: 760px;
            opacity: 0.95;
        }

        .sponsor-hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .sponsor-hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .sponsor-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .sponsor-step {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-left: 4px solid var(--sams-blue);
            border-radius: 4px;
            padding: 12px 14px;
        }

        .sponsor-step .step-no {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--sams-blue);
            margin-bottom: 4px;
        }

        .sponsor-step strong {
            display: block;
            font-size: 14px;
            color: var(--sams-text);
        }

        .sponsor-step span {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: var(--sams-muted);
        }

        .pending-banner {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-left: 4px solid var(--sams-blue);
            border-radius: 4px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .pending-banner h2 {
            margin: 0 0 4px;
            font-size: 16px;
            color: var(--sams-text);
        }

        .pending-banner p {
            margin: 0;
            font-size: 13px;
            color: var(--sams-muted);
        }

        .pending-banner .btn {
            background: var(--sams-blue);
            border-color: var(--sams-blue);
            color: #fff;
            font-weight: 700;
        }

        .sponsor-toolbar {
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

        .sponsor-search {
            position: relative;
            flex: 1 1 240px;
            max-width: 420px;
        }

        .sponsor-search i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sams-muted);
        }

        .sponsor-search input {
            width: 100%;
            height: 36px;
            padding: 6px 12px 6px 32px;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            font-size: 13px;
        }

        .sponsor-search input:focus {
            outline: none;
            border-color: var(--sams-blue);
            box-shadow: 0 0 0 3px rgba(0, 143, 245, 0.15);
        }

        .sponsor-count {
            font-size: 12px;
            color: var(--sams-muted);
            font-weight: 600;
        }

        .sponsor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 14px;
        }

        .sponsor-card {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            overflow: hidden;
            min-height: 100%;
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.04);
        }

        .sponsor-card:hover,
        .sponsor-card:focus {
            border-color: var(--sams-blue);
            color: var(--sams-text);
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 143, 245, 0.16);
        }

        .sponsor-card-accent {
            height: 6px;
            background: var(--sams-blue);
        }

        .sponsor-card-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 16px;
        }

        .sponsor-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .sponsor-card h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--sams-text);
        }

        .sponsor-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--sams-soft);
            color: var(--sams-blue-dark);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .sponsor-badge.is-empty {
            color: var(--sams-muted);
        }

        .sponsor-card ul {
            margin: 0 0 14px;
            padding: 0 0 0 18px;
            color: var(--sams-muted);
            font-size: 13px;
            line-height: 1.5;
            flex-grow: 1;
        }

        .sponsor-card li + li {
            margin-top: 4px;
        }

        .sponsor-card-action {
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

        .sponsor-card:hover .sponsor-card-action,
        .sponsor-card:focus .sponsor-card-action {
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
            .sponsor-hero {
                padding: 18px 16px;
            }

            .sponsor-hero h1 {
                font-size: 20px;
            }

            .sponsor-steps {
                grid-template-columns: 1fr;
            }

            .sponsor-search {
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
                <li class="active">Book Sponsorship Packages</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content sponsor-booking-page">
        @php
            $packageGroups = $packageGroups ?? collect();
            $booked_package = $booked_package ?? collect();
            $pendingBooking = $booked_package->first();
            $pendingGroupId = optional($pendingBooking)->packageGroup;
            $eventName = optional($event ?? null)->event_name;
            $eventStart = optional($event ?? null)->event_start_date;
            $eventEnd = optional($event ?? null)->event_end_date;
            $eventLocation = optional($event ?? null)->event_location;
        @endphp

        <div class="sponsor-hero">
            <p class="eyebrow">Sponsorship packages booking</p>
            <h1>{{ $eventName ?: 'Sponsorship packages' }}</h1>
            <p>Choose a package group, then select the company and sponsorship package to book.</p>
            <div class="sponsor-hero-meta">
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
                    <i class="icon-stack"></i>
                    {{ $packageGroups->count() }} {{ \Illuminate\Support\Str::plural('package group', $packageGroups->count()) }}
                </span>
            </div>
        </div>

        <div class="sponsor-steps">
            <div class="sponsor-step">
                <span class="step-no">Step 1</span>
                <strong>Choose a package group</strong>
                <span>Review Platinum, Gold, Silver, and other sponsorship levels.</span>
            </div>
            <div class="sponsor-step">
                <span class="step-no">Step 2</span>
                <strong>Select company and package</strong>
                <span>Search the company, then choose a published package.</span>
            </div>
            <div class="sponsor-step">
                <span class="step-no">Step 3</span>
                <strong>Confirm booking</strong>
                <span>Review the selected package and confirm to generate the invoice.</span>
            </div>
        </div>

        @if ($pendingBooking)
            <div class="pending-banner">
                <div>
                    <h2>Pending sponsorship booking</h2>
                    <p>
                        {{ $pendingBooking->companyName ?: 'A company' }}
                        already has {{ $booked_package->count() }}
                        {{ \Illuminate\Support\Str::plural('package', $booked_package->count()) }}
                        waiting for confirmation.
                    </p>
                </div>
                @if ($pendingGroupId)
                    <a class="btn" href="{{ route('book-packages.edit', ['book_package' => $pendingGroupId]) }}">
                        Continue booking <i class="icon-arrow-right13"></i>
                    </a>
                @else
                    <a class="btn" href="{{ route('book-packages.index') }}">
                        Review booking
                    </a>
                @endif
            </div>
        @endif

        @if ($packageGroups->count() === 0)
            <div class="empty-state">
                <h2>No package groups available</h2>
                <p>Sponsorship package groups have not been published yet. Please check again later.</p>
            </div>
        @else
            <div class="sponsor-toolbar">
                <div class="sponsor-search">
                    <i class="icon-search4"></i>
                    <input type="search" id="sponsorGroupSearch" placeholder="Search package groups" autocomplete="off">
                </div>
                <div class="sponsor-count" id="sponsorGroupCount">
                    {{ $packageGroups->count() }} {{ \Illuminate\Support\Str::plural('group', $packageGroups->count()) }}
                </div>
            </div>

            <div class="sponsor-grid" id="sponsorGroupGrid">
                @foreach ($packageGroups as $item)
                    @php
                        $benefitLines = $item->benefitLines ?? collect();
                        $searchText = strtolower(trim($item->packageGroupName.' '.$item->packageGroupDescription));
                        $publishedCount = (int) ($item->publishedPackageCount ?? 0);
                    @endphp
                    <a class="sponsor-card"
                        href="{{ route('book-packages.edit', ['book_package' => $item->packageGroupId]) }}"
                        data-search="{{ $searchText }}">
                        <div class="sponsor-card-accent" style="background-color: {{ $item->backgroundColor ?: 'rgb(0, 143, 245)' }};"></div>
                        <div class="sponsor-card-body">
                            <div class="sponsor-card-top">
                                <h2>{{ $item->packageGroupName }}</h2>
                                <span class="sponsor-badge {{ $publishedCount === 0 ? 'is-empty' : '' }}">
                                    @if ($publishedCount > 0)
                                        {{ $publishedCount }} {{ \Illuminate\Support\Str::plural('package', $publishedCount) }}
                                    @else
                                        No packages
                                    @endif
                                </span>
                            </div>
                            @if ($benefitLines->count())
                                <ul>
                                    @foreach ($benefitLines->take(4) as $benefit)
                                        <li>{{ $benefit }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <ul>
                                    <li>Open this group to review available sponsorship packages.</li>
                                </ul>
                            @endif
                            <span class="sponsor-card-action">
                                Book this group <i class="icon-arrow-right13"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="no-results" id="sponsorGroupEmpty">
                <h2>No matching package groups</h2>
                <p>Try a different search term, such as Platinum, Gold, or Bronze.</p>
            </div>
        @endif
    </div>
</x-app-layout>

<script>
    (function () {
        var input = document.getElementById('sponsorGroupSearch');
        var cards = Array.prototype.slice.call(document.querySelectorAll('#sponsorGroupGrid .sponsor-card'));
        var count = document.getElementById('sponsorGroupCount');
        var empty = document.getElementById('sponsorGroupEmpty');

        if (!input || !cards.length) {
            return;
        }

        function applySearch() {
            var query = (input.value || '').toLowerCase().trim();
            var visible = 0;

            cards.forEach(function (card) {
                var match = !query || (card.getAttribute('data-search') || '').indexOf(query) !== -1;
                card.style.display = match ? '' : 'none';
                if (match) {
                    visible += 1;
                }
            });

            if (count) {
                count.textContent = visible + (visible === 1 ? ' group' : ' groups');
            }

            if (empty) {
                empty.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        input.addEventListener('input', applySearch);
    })();
</script>
