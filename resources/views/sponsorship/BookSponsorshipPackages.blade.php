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

        .sponsor-hero-meta span,
        .sponsor-hero-meta a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            color: #fff;
        }

        .sponsor-hero-meta a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            text-decoration: none;
        }

        .sponsor-panel {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 18px;
            margin-bottom: 16px;
        }

        .sponsor-panel h2 {
            margin: 0 0 6px;
            font-size: 18px;
            color: var(--sams-text);
        }

        .sponsor-panel .lead {
            margin: 0 0 16px;
            font-size: 13px;
            color: var(--sams-muted);
        }

        .sponsor-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .sponsor-form-grid .form-group {
            margin-bottom: 0;
        }

        .sponsor-form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .sponsor-form-actions .btn-primary,
        .confirm-actions .btn-primary {
            background: var(--sams-blue);
            border-color: var(--sams-blue);
            font-weight: 700;
        }

        .benefit-list {
            margin: 0;
            padding: 0 0 0 18px;
            color: var(--sams-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .benefit-list li + li {
            margin-top: 4px;
        }

        .booked-list {
            display: grid;
            gap: 10px;
        }

        .booked-item {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 12px 14px;
            background: var(--sams-soft);
        }

        .booked-item strong {
            display: block;
            color: var(--sams-text);
            font-size: 14px;
        }

        .booked-item span {
            display: block;
            margin-top: 2px;
            color: var(--sams-muted);
            font-size: 13px;
        }

        .empty-state {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 28px 20px;
            text-align: center;
            color: var(--sams-muted);
        }

        .empty-state h2 {
            margin: 0 0 8px;
            font-size: 18px;
            color: var(--sams-text);
        }

        .empty-state p {
            margin: 0 0 14px;
            font-size: 14px;
        }

        .confirm-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        @media (max-width: 767px) {
            .sponsor-hero {
                padding: 18px 16px;
            }

            .sponsor-hero h1 {
                font-size: 20px;
            }

            .sponsor-form-grid {
                grid-template-columns: 1fr;
            }

            .sponsor-form-actions,
            .confirm-actions {
                justify-content: stretch;
            }

            .sponsor-form-actions .btn,
            .confirm-actions .btn {
                width: 100%;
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
                    <a href="{{ route('book-packages.index') }}">Book Sponsorship Packages</a>
                </li>
                <li class="active">{{ optional($packageGroup)->packageGroupName ?: 'Select package' }}</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content sponsor-booking-page">
        @php
            $booked_package = $booked_package ?? collect();
            $packages = $packages ?? collect();
            $pendingBooking = $booked_package->first();
            $hasPending = $booked_package->count() > 0;
            $groupName = optional($packageGroup)->packageGroupName ?: 'Sponsorship package';
            $benefitLines = optional($packageGroup)->benefitLines ?? collect();
            $eventName = optional($event ?? null)->event_name;
        @endphp

        <div class="sponsor-hero">
            <p class="eyebrow">{{ $eventName ?: 'Sponsorship packages booking' }}</p>
            <h1>{{ $groupName }}</h1>
            <p>
                @if ($hasPending)
                    Review the selected package, then confirm the booking to generate the invoice.
                @else
                    Select the company and a published package in this group.
                @endif
            </p>
            <div class="sponsor-hero-meta">
                <a href="{{ route('book-packages.index') }}">
                    <i class="icon-arrow-left13"></i> All package groups
                </a>
                <span>
                    <i class="icon-stack"></i>
                    {{ $packages->count() }} {{ \Illuminate\Support\Str::plural('published package', $packages->count()) }}
                </span>
            </div>
        </div>

        @if ($benefitLines->count())
            <div class="sponsor-panel">
                <h2>Group benefits</h2>
                <p class="lead">These benefits apply to packages in this group.</p>
                <ul class="benefit-list">
                    @foreach ($benefitLines as $benefit)
                        <li>{{ $benefit }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (!$hasPending)
            @if ($packages->count() === 0)
                <div class="empty-state">
                    <h2>No published packages in this group</h2>
                    <p>There are currently no published sponsorship packages under {{ $groupName }}. Choose another group or publish a package first.</p>
                    <a href="{{ route('book-packages.index') }}" class="btn btn-primary">Back to package groups</a>
                </div>
            @else
                <div class="sponsor-panel">
                    <h2>Book a package</h2>
                    <p class="lead">Search the company, choose a package, then book it for confirmation.</p>
                    <form action="{{ route('book-packages.store') }}" method="POST">
                        @csrf
                        <div class="sponsor-form-grid">
                            <div class="form-group">
                                <label>Customer / Company Name <i class="text-danger">*</i></label>
                                <select id="search-select" name="customer_name" required></select>
                                <span class="text-danger">
                                    @error('customer_name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="form-group" id="package">
                                <label>Package Name <i class="text-danger">*</i></label>
                                <select id="type" name="package_name" required>
                                    <option value="">Select sponsorship package</option>
                                    @foreach ($packages as $value)
                                        <option value="{{ $value->package_id }}" {{ old('package_name') == $value->package_id ? 'selected' : '' }}>
                                            {{ $value->package_name }} - {{ number_format($value->package_amount) }} {{ $value->type_of_currency }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger">
                                    @error('package_name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <input type="hidden" name="booking" value="booking">
                        <div class="sponsor-form-actions">
                            <button type="submit" class="btn btn-primary btn-ladda btn-ladda-spinner">
                                <span class="ladda-label">Book Package</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        @else
            <div class="sponsor-panel">
                <h2>{{ $pendingBooking->companyName ?: 'Selected company' }} bookings</h2>
                <p class="lead">
                    Confirm this booking to generate the invoice, or remove a package if you need to start again.
                </p>

                @if (!empty($packageBenefits))
                    <p class="lead"><strong>Package benefits:</strong> {{ $packageBenefits }}</p>
                @endif

                <div class="booked-list">
                    @foreach ($booked_package as $item)
                        <div class="booked-item">
                            <div>
                                <strong>{{ $item->package_name }}</strong>
                                <span>{{ number_format($item->customer_amount, 2) }} {{ $item->type_of_currency }}</span>
                            </div>
                            <form action="{{ route('sponsorship-bookings.destroy', ['sponsorship_booking' => $item->booking_id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-default border-warning text-danger">
                                    Remove <i class="icon-cross"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('adviceNotes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $pendingBooking->companyID }}">
                    <input type="hidden" name="event" value="{{ $pendingBooking->exhibition_year }}">
                    <input type="hidden" name="advice_note" value="ok">
                    <input type="hidden" name="source" value="sponsor">
                    <input type="hidden" name="advice_note_description" value="{{ $packageBenefits }}">
                    <div class="confirm-actions">
                        <button type="submit" class="btn btn-primary">
                            Confirm Booking <i class="icon-arrow-right13"></i>
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>

<script>
    $(document).ready(function() {
        if (!$('#search-select').length) {
            return;
        }

        $('#search-select').select2({
            ajax: {
                url: '{{ route('search_companies') }}',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.companyID,
                                text: item.registrationID + ' || ' + item.companyName +
                                    ' || ' + item.companyPhone + ' || ' + item.companyEmail,
                            };
                        })
                    };
                },
                cache: true
            },
            placeholder: 'Search Companies by company name or Tantrade Service Registration Number',
            minimumInputLength: 0,
            width: '100%'
        });
    });
</script>
