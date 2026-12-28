<x-app-layout>
    <title>{{ env('APP_NAME') }} | Booking</title>

    <style>
        .booking-map-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
            overflow-x: hidden;
            padding-bottom: 128px;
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

        .booking-panel {
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .booking-panel h2 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
            color: var(--sams-text);
        }

        .booking-panel p,
        .booking-help {
            margin: 0;
            font-size: 13px;
            line-height: 1.5;
            color: var(--sams-muted);
        }

        .booking-panel label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--sams-text);
        }

        .allowed-toggle {
            width: 100%;
            text-align: left;
            background: var(--sams-soft);
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 12px 14px;
            cursor: pointer;
        }

        .allowed-toggle strong {
            display: block;
            color: var(--sams-text);
            font-size: 14px;
        }

        .allowed-toggle span {
            display: block;
            margin-top: 4px;
            color: var(--sams-muted);
            font-size: 12px;
        }

        .allowed-body {
            margin-top: 12px;
            font-size: 13px;
            line-height: 1.6;
            color: var(--sams-text);
        }

        .map-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .map-legend,
        .map-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .legend-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .legend-chip:before {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 2px;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }

        .legend-available {
            background: #e8f6ee;
            color: #1b7a3a;
        }

        .legend-available:before {
            background: #7dcea0;
        }

        .legend-selected {
            background: #e8f4fd;
            color: var(--sams-blue-dark);
        }

        .legend-selected:before {
            background: var(--sams-blue);
        }

        .legend-booked {
            background: #eceff1;
            color: #546e7a;
        }

        .legend-booked:before {
            background: #cfd8dc;
        }

        .map-btn {
            min-width: 36px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--sams-line);
            background: #fff;
            color: var(--sams-text);
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .map-btn:hover,
        .map-btn:focus {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            outline: none;
        }

        .map-hint {
            margin: 0 0 10px;
            font-size: 12px;
            color: var(--sams-muted);
        }

        .pavilion-map-viewport {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            background: #f8fafc;
            cursor: grab;
            scrollbar-width: thin;
        }

        .pavilion-map-viewport.is-dragging {
            cursor: grabbing;
            user-select: none;
        }

        .pavilion-map-stage {
            display: inline-block;
            min-width: 100%;
            transform-origin: 0 0;
        }

        .pavilion-map-viewport .scrollable-row {
            margin: 0 auto;
            background: #fff;
        }

        .pavilion-map-viewport .booth {
            display: inline-block;
            min-width: 74px;
            margin: 3px;
            padding: 6px 4px !important;
            border-radius: 3px;
            font-size: 11px !important;
            text-align: center;
            text-decoration: none !important;
            vertical-align: top;
            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.04);
            cursor: pointer;
        }

        .pavilion-map-viewport .booth[style*="0, 255, 0"] {
            background: #d9f2e3 !important;
            border-color: #2e7d32 !important;
            color: #145c2c !important;
        }

        .pavilion-map-viewport .booth[style*="211, 211, 211"] {
            background: #eceff1 !important;
            border-color: #90a4ae !important;
            color: #546e7a !important;
            cursor: not-allowed;
        }

        .pavilion-map-viewport .booth:hover {
            background: #fff !important;
        }

        .pavilion-map-viewport .booth.is-selected,
        .pavilion-map-viewport .booth:has(input:checked:not(:disabled)) {
            background: var(--sams-blue) !important;
            border-color: var(--sams-blue-dark) !important;
            color: #fff !important;
        }

        .pavilion-map-viewport .booth .radio-inline {
            margin: 0;
            padding: 0;
            font-weight: 700;
        }

        .pavilion-map-viewport .booth input {
            margin-right: 4px;
        }

        .selected-booths {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }

        .selected-booths .empty-selection {
            font-size: 12px;
            color: var(--sams-muted);
        }

        .selected-chip {
            border: 1px solid var(--sams-blue);
            background: #e8f4fd;
            color: var(--sams-blue-dark);
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .booking-action-bar {
            position: fixed;
            left: calc(var(--sams-sidebar-w, 260px) + 28px);
            right: 28px;
            bottom: calc(var(--sams-footer-h, 48px) + 10px);
            z-index: 1020;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid var(--sams-line);
            border-radius: 4px;
            padding: 12px 14px;
            box-shadow: 0 8px 24px rgba(31, 41, 51, 0.16);
        }

        body.sidebar-xs .booking-action-bar {
            left: 84px;
        }

        .booking-action-bar .selection-summary {
            font-size: 13px;
            color: var(--sams-text);
            font-weight: 600;
        }

        .booking-action-bar .selection-summary span {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            font-weight: 500;
            color: var(--sams-muted);
        }

        .booking-action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .clear-selection {
            border: 0;
            background: transparent;
            color: #c62828;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            padding: 8px 4px;
        }

        #confirmBookingBtn {
            min-width: 180px;
            background: var(--sams-blue);
            border-color: var(--sams-blue);
        }

        #confirmBookingBtn:hover,
        #confirmBookingBtn:focus {
            background: var(--sams-blue-dark);
            border-color: var(--sams-blue-dark);
        }

        @media (max-width: 768px) {
            .booking-map-page {
                padding-bottom: 210px;
            }

            .booking-hero {
                padding: 18px 16px;
            }

            .booking-hero h1 {
                font-size: 20px;
            }

            .booking-steps {
                grid-template-columns: 1fr;
            }

            .booking-action-bar {
                left: 12px;
                right: 12px;
                bottom: calc(var(--sams-footer-h, 48px) + 8px);
                align-items: stretch;
            }

            .booking-action-buttons,
            #confirmBookingBtn {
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
                    <a href="{{ route('booking.index') }}">Space Booking</a>
                </li>
                @if (!empty($spaceCategory))
                    <li>
                        <a href="{{ route('event-booking-spaces.show', ['event_booking_space' => $spaceCategory->category_id]) }}">
                            {{ $spaceCategory->category_name }}
                        </a>
                    </li>
                @endif
                <li class="active">Confirm booking</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content booking-map-page">
        @foreach ($pavilions as $item) @endforeach

        @php
            $eventName = $activeEvent['event_name'] ?? null;
            $availableBooths = 0;
            $bookedBoothCount = 0;
            foreach ($booths as $stand) {
                $isBooked = $stand->bookingStatus == 'RESERVED';
                foreach ($bookedBooths as $booked) {
                    if ($booked->boothID == $stand->boothID) {
                        $isBooked = true;
                    }
                }
                if ($isBooked) {
                    $bookedBoothCount++;
                } else {
                    $availableBooths++;
                }
            }
        @endphp

        <div class="booking-hero">
            <p class="eyebrow">Exhibition space booking</p>
            <h1>{{ $item->pavilionName }}</h1>
            <p>{{ $item->pavilionDescription ?: 'Review the pavilion map, select available booths, then confirm the booking.' }}</p>
            <div class="booking-hero-meta">
                @if ($eventName)
                    <span><i class="icon-calendar"></i> {{ $eventName }}</span>
                @endif
                @if (!empty($spaceCategory))
                    <span>{{ $spaceCategory->category_name }}</span>
                @endif
                <span>{{ number_format((float) $item->pavilion_size, 2) }} m²</span>
                @if ($number_of_booths > 0)
                    <span>{{ $availableBooths }} available</span>
                    <span>{{ $bookedBoothCount }} booked</span>
                @else
                    <span>Whole space booking</span>
                @endif
            </div>
        </div>

        <div class="booking-steps">
            <div class="booking-step is-done">
                <span class="step-no">Step 1</span>
                <strong>Choose a category</strong>
                <span>The space category is selected.</span>
            </div>
            <div class="booking-step is-done">
                <span class="step-no">Step 2</span>
                <strong>Select a space</strong>
                <span>{{ $item->pavilionName }} is open.</span>
            </div>
            <div class="booking-step is-current">
                <span class="step-no">Step 3</span>
                <strong>Confirm booking</strong>
                <span>Choose the company{{ $number_of_booths > 0 ? ' and booths' : '' }}, then confirm.</span>
            </div>
        </div>

        <div class="booking-panel">
            <button type="button" class="allowed-toggle" data-toggle="collapse" data-target="#allowedCategories">
                <strong>Allowed sectors</strong>
                <span>Confirm the company category is allowed before booking.</span>
            </button>
            <div class="collapse" id="allowedCategories">
                <div class="allowed-body">
                    {{ $item->allowedForBooking ?: 'No sector restriction is recorded for this space.' }}
                </div>
            </div>
        </div>

        <form id="bookingForm"
              action="{{ route('booking.store') }}"
              method="POST">
            @csrf

            <div class="booking-panel">
                <label for="search-select">
                    Company / Institution
                    <span class="text-danger">*</span>
                </label>
                <select id="search-select"
                        name="company_name"
                        required></select>
                <p class="booking-help" style="margin-top: 8px;">Search by company name or TSRN, then select the exhibitor.</p>
            </div>

            @if ($number_of_booths > 0)
                <div class="booking-panel">
                    <h2>Select booths</h2>
                    <p class="map-hint">Scroll left or right to view the full pavilion map. Drag the map, use the arrows, or pinch/zoom to inspect booths. Click an available booth to select it.</p>

                    <div class="map-toolbar">
                        <div class="map-legend">
                            <span class="legend-chip legend-available">Available</span>
                            <span class="legend-chip legend-selected">Selected</span>
                            <span class="legend-chip legend-booked">Booked</span>
                        </div>
                        <div class="map-controls">
                            <button type="button" class="map-btn" id="mapScrollLeft" aria-label="Scroll map left">‹</button>
                            <button type="button" class="map-btn" id="mapScrollRight" aria-label="Scroll map right">›</button>
                            <button type="button" class="map-btn" id="mapZoomOut" aria-label="Zoom out">−</button>
                            <button type="button" class="map-btn" id="mapZoomReset" aria-label="Reset zoom">100%</button>
                            <button type="button" class="map-btn" id="mapZoomIn" aria-label="Zoom in">+</button>
                        </div>
                    </div>

                    <div class="pavilion-map-viewport" id="pavilionMapViewport" tabindex="0" aria-label="Pavilion floor map">
                        <div class="pavilion-map-stage" id="pavilionMapStage">
                            @if (strtoupper($item->pavilionName)=='KARUME HALL')
                                @include('space.FloorPlans.KarumeHall')
                            @elseif (strtoupper($item->pavilionName)=='MANYARA PAVILION' || strtoupper($item->pavilionName)=='MIKUMI PAVILION')
                                @include('space.FloorPlans.40StandPavilions')
                            @elseif (strtoupper($item->pavilionName)=='KILIMANJARO HALL')
                                @include('space.FloorPlans.KilimanjaroHall')
                            @elseif (strtoupper($item->pavilionName)=='KIJIJI CHA WIZARA YA UTAMADUNI SANAA NA MICHEZO')
                                @include('space.FloorPlans.117Booth')
                            @else
                                @include('space.FloorPlans.FourTierFloorMap')
                            @endif
                        </div>
                    </div>

                    <div class="selected-booths" id="selectedBooths">
                        <span class="empty-selection">No booths selected yet.</span>
                    </div>
                </div>
            @else
                @foreach ($pavilions as $space)
                    <input type="hidden"
                           name="spaceName[]"
                           value="{{ $id }}">
                @endforeach
            @endif

            <input type="hidden" name="space" value="booth">

            <div class="booking-action-bar">
                <div class="selection-summary" id="selectionSummary">
                    @if ($number_of_booths > 0)
                        0 booths selected
                        <span>Select at least one available booth to continue.</span>
                    @else
                        Whole space selected
                        <span>Confirm the company, then complete the booking.</span>
                    @endif
                </div>
                <div class="booking-action-buttons">
                    @if ($number_of_booths > 0)
                        <button type="button"
                                id="clearSelection"
                                class="clear-selection">
                            Clear selection
                        </button>
                    @endif
                    <button type="button"
                            id="confirmBookingBtn"
                            class="btn btn-primary btn-lg btn-ladda btn-ladda-spinner"
                            {{ $number_of_booths > 0 ? 'disabled' : '' }}>
                        Confirm Booking
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>

<script src="{{ asset('assets/js/plugins/forms/selects/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/notifications/sweet_alert.min.js') }}"></script>

<script>
$(document).ready(function () {

    $('#search-select').select2({
        ajax: {
            url: '{{ route('search_companies') }}',
            dataType: 'json',
            delay: 250,
            data: params => ({ q: params.term, space_category_id: '{{ $spaceCategory->category_id ?? '' }}' }),
            processResults: data => ({
                results: $.map(data, function(item) {
                    return {
                        id: item.companyID,
                        text: item.registrationID + ' || ' +
                              item.companyName + ' || ' +
                              item.companyPhone + ' || ' +
                              item.companyEmail
                    };
                })
            }),
            cache: true
        },
        placeholder: 'Search company by name or TSRN',
        minimumInputLength: 0,
        width: '100%'
    });

    const hasBooths = {{ $number_of_booths > 0 ? 'true' : 'false' }};
    const viewport = document.getElementById('pavilionMapViewport');
    const stage = document.getElementById('pavilionMapStage');
    let mapScale = 1;
    let baseMapWidth = 0;
    let dragState = null;
    let suppressBoothClick = false;

    function selectedInputs() {
        return $('input[name="spaceName[]"]:checked').not(':disabled');
    }

    function selectedCount() {
        return $('input[type=checkbox]:checked, input[type=radio]:checked').not(':disabled').length;
    }

    function boothLabel(input) {
        return $.trim($(input).closest('.booth').text()) || 'Booth';
    }

    function refreshSelectedBooths() {
        if (!hasBooths) {
            return;
        }

        $('.booth').removeClass('is-selected');
        const chips = [];
        selectedInputs().each(function () {
            const $booth = $(this).closest('.booth');
            $booth.addClass('is-selected');
            chips.push(
                '<button type="button" class="selected-chip" data-booth="' + $(this).val() + '">' +
                boothLabel(this) +
                '</button>'
            );
        });

        const count = selectedInputs().length;
        $('#selectedBooths').html(
            count
                ? chips.join('')
                : '<span class="empty-selection">No booths selected yet.</span>'
        );
        $('#selectionSummary').html(
            count + (count === 1 ? ' booth selected' : ' booths selected') +
            '<span>' + (count ? 'Review the selection, then confirm the booking.' : 'Select at least one available booth to continue.') + '</span>'
        );
    }

    function updateButton() {
        const btn = $('#confirmBookingBtn');
        const count = selectedCount();

        if (!hasBooths) {
            btn.prop('disabled', false).text('Confirm Booking');
            return;
        }

        if (count > 0) {
            btn.prop('disabled', false).text('Confirm Booking');
        } else {
            btn.prop('disabled', true).text('Confirm Booking');
        }

        refreshSelectedBooths();
    }

    function applyMapScale() {
        if (!stage) {
            return;
        }
        if (!baseMapWidth) {
            stage.style.transform = 'none';
            stage.style.width = 'auto';
            baseMapWidth = stage.scrollWidth;
        }
        stage.style.transform = 'scale(' + mapScale + ')';
        stage.style.width = (baseMapWidth * mapScale) + 'px';
        $('#mapZoomReset').text(Math.round(mapScale * 100) + '%');
    }

    function setMapScale(nextScale) {
        mapScale = Math.min(1.6, Math.max(0.7, nextScale));
        applyMapScale();
    }

    function scrollMap(direction) {
        if (!viewport) {
            return;
        }
        viewport.scrollBy({ left: direction * Math.max(240, viewport.clientWidth * 0.7), behavior: 'smooth' });
    }

    $(document).on('change',
        'input[type=checkbox], input[type=radio]',
        updateButton
    );

    $(document).on('click', '.booth', function (event) {
        if (suppressBoothClick) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        }

        var input = this.querySelector('input[name="spaceName[]"]');

        if ($(event.target).is('input')) {
            return;
        }

        event.preventDefault();

        if (!input || input.disabled) {
            return;
        }

        input.checked = !input.checked;
        $(input).trigger('change');
    });

    $('#clearSelection').on('click', function () {
        $('input[type=checkbox], input[type=radio]').not(':disabled').prop('checked', false);
        updateButton();
    });

    $('#selectedBooths').on('click', '.selected-chip', function () {
        const boothId = $(this).data('booth');
        const input = document.querySelector('input[name="spaceName[]"][value="' + boothId + '"]');
        if (!input || !viewport) {
            return;
        }
        const booth = input.closest('.booth');
        if (booth) {
            booth.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    });

    $('#mapScrollLeft').on('click', function () { scrollMap(-1); });
    $('#mapScrollRight').on('click', function () { scrollMap(1); });
    $('#mapZoomIn').on('click', function () { setMapScale(mapScale + 0.1); });
    $('#mapZoomOut').on('click', function () { setMapScale(mapScale - 0.1); });
    $('#mapZoomReset').on('click', function () { setMapScale(1); });

    if (viewport) {
        viewport.addEventListener('mousedown', function (event) {
            if (event.button !== 0) {
                return;
            }
            dragState = {
                x: event.pageX,
                left: viewport.scrollLeft,
                moved: false
            };
            viewport.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', function (event) {
            if (!dragState) {
                return;
            }
            const delta = event.pageX - dragState.x;
            if (Math.abs(delta) > 4) {
                dragState.moved = true;
            }
            viewport.scrollLeft = dragState.left - delta;
        });

        window.addEventListener('mouseup', function () {
            if (!dragState) {
                return;
            }
            suppressBoothClick = dragState.moved;
            dragState = null;
            viewport.classList.remove('is-dragging');
            window.setTimeout(function () {
                suppressBoothClick = false;
            }, 0);
        });

        viewport.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                scrollMap(-1);
            }
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                scrollMap(1);
            }
        });
    }

    $('#confirmBookingBtn').on('click', function () {

        if (!$('#search-select').val()) {
            window.samsToast('error', 'Select a company before confirming the booking.');
            return;
        }

        swal({
            title: 'Confirm Booking',
            text: hasBooths
                ? 'You are about to confirm selected booth(s).'
                : 'You are about to confirm this booking.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a73e8',
            confirmButtonText: 'Yes, Confirm',
            cancelButtonText: 'Cancel'
        }, function (isConfirm) {
            if (isConfirm) {
                $('#confirmBookingBtn')
                    .prop('disabled', true);
                $('#bookingForm').submit();
            }
        });
    });

    updateButton();
});
</script>
