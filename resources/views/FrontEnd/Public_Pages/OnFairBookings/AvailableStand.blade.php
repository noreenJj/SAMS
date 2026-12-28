<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Review the pavilion floor map and booth availability before signing in to book.">
    <title>{{ $pavilion->pavilionName ?? 'Pavilion' }} floor map | {{ env('APP_NAME', 'SAMS') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .booking-map-page {
            --sams-blue: rgb(0, 143, 245);
            --sams-blue-dark: rgb(16, 140, 230);
            --sams-text: #1f2933;
            --sams-muted: #5f6b76;
            --sams-line: #d9e2ec;
            --sams-soft: #f4f8fb;
            background: var(--sams-soft);
            padding: 20px 0 120px;
            color: var(--sams-text);
            overflow-x: hidden;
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
            padding: 5px 10px;
            border: 1px solid var(--sams-line);
            background: var(--sams-soft);
            font-size: 12px;
            font-weight: 600;
        }

        .booking-panel {
            background: #fff;
            border: 1px solid var(--sams-line);
            padding: 16px;
            margin-bottom: 16px;
        }

        .booking-panel h2 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
        }

        .map-hint {
            margin: 0 0 10px;
            font-size: 13px;
            color: var(--sams-muted);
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
            font-size: 12px;
            font-weight: 600;
        }

        .legend-chip:before {
            content: '';
            width: 12px;
            height: 12px;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }

        .legend-available { background: #e8f6ee; color: #1b7a3a; }
        .legend-available:before { background: #7dcea0; }
        .legend-booked { background: #eceff1; color: #546e7a; }
        .legend-booked:before { background: #cfd8dc; }

        .map-btn {
            min-width: 36px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--sams-line);
            background: #fff;
            color: var(--sams-text);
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

        .pavilion-map-viewport {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid var(--sams-line);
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

        .pavilion-map-viewport .booth .radio-inline {
            margin: 0;
            padding: 0;
            font-weight: 700;
        }

        .pavilion-map-viewport .booth input {
            margin-right: 4px;
        }

        .booking-notice {
            display: none;
            margin-bottom: 14px;
            padding: 12px 14px;
            background: #e8f4fe;
            border: 1px solid #b6dcfa;
            font-size: 14px;
        }

        .booking-action-bar {
            position: fixed;
            left: 16px;
            right: 16px;
            bottom: 16px;
            z-index: 1020;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid var(--sams-line);
            padding: 12px 14px;
            box-shadow: 0 8px 24px rgba(31, 41, 51, 0.16);
        }

        .booking-action-bar .selection-summary {
            font-size: 13px;
            font-weight: 600;
        }

        .booking-action-bar .selection-summary span {
            display: block;
            margin-top: 2px;
            font-weight: 400;
            color: var(--sams-muted);
        }

        .booking-action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-login,
        .btn-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-login {
            background: var(--sams-blue);
            color: #fff;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: var(--sams-blue-dark);
            color: #fff;
            text-decoration: none;
        }

        .btn-register {
            border: 1px solid var(--sams-line);
            color: var(--sams-text);
            background: #fff;
        }

        .btn-register:hover,
        .btn-register:focus {
            border-color: var(--sams-blue);
            color: var(--sams-blue);
            text-decoration: none;
        }

        @media (max-width: 767px) {
            .booking-intro h1 { font-size: 24px; }
            .booking-action-bar { left: 8px; right: 8px; bottom: 8px; }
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
        $categoryId = optional($category)->category_id;
        $categoryName = optional($category)->category_name ?: 'Exhibition space';
    @endphp

    <main class="booking-map-page">
        <div class="booking-wrap">
            <nav class="booking-crumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span>/</span>
                <a href="{{ route('exhibition_space_booking.index') }}">Exhibition Space</a>
                @if ($categoryId)
                    <span>/</span>
                    <a href="{{ route('exhibition_space_booking.show', ['exhibition_space_booking' => $categoryId]) }}">{{ $categoryName }}</a>
                @endif
                <span>/</span>
                <span>{{ $pavilion->pavilionName }}</span>
            </nav>

            <section class="booking-intro">
                <p class="eyebrow">Pavilion floor map</p>
                <h1>{{ $pavilion->pavilionName }}</h1>
                <p>{{ $pavilion->pavilionDescription ?: 'Review the pavilion map, then sign in to select available booths and complete the booking.' }}</p>
                <div class="booking-meta">
                    @if (!empty($event->event_name))
                        <span>{{ $event->event_name }}</span>
                    @endif
                    <span>{{ $categoryName }}</span>
                    <span>{{ number_format((float) $pavilion->pavilion_size, 2) }} m²</span>
                    @if ($number_of_booths > 0)
                        <span>{{ $availableBooths }} unbooked</span>
                        <span>{{ $bookedBoothCount }} booked</span>
                    @else
                        <span>Whole space booking</span>
                    @endif
                </div>
            </section>

            <div class="booking-notice" id="mapNotice" role="status"></div>

            @if ($number_of_booths > 0)
                <div class="booking-panel">
                    <h2>Select booths</h2>
                    <p class="map-hint">Scroll left or right to view the full pavilion map. Drag the map, use the arrows, or zoom to inspect booths. Booked booths are shown as booked. Sign in to select available booths.</p>

                    <div class="map-toolbar">
                        <div class="map-legend">
                            <span class="legend-chip legend-available">Unbooked</span>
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
                            @include('space.FloorPlans.pavilion-map', ['pavilionName' => $pavilion->pavilionName])
                        </div>
                    </div>
                </div>
            @else
                <div class="booking-panel">
                    <h2>Whole space booking</h2>
                    <p class="map-hint">This space is booked as a whole pavilion, hall, or plot. Sign in to continue with the booking.</p>
                </div>
            @endif
        </div>
    </main>

    <div class="booking-action-bar">
        <div class="selection-summary">
            @if ($number_of_booths > 0)
                Floor map ready
                <span>Sign in to select unbooked booths and confirm the booking.</span>
            @else
                Whole space selected
                <span>Sign in to confirm this booking.</span>
            @endif
        </div>
        <div class="booking-action-buttons">
            <a class="btn-register" href="{{ route('register.form') }}">Create account</a>
            <a class="btn-login" href="{{ route('login') }}">Sign in to book</a>
        </div>
    </div>

    @include('FrontEnd.Public_Pages.Layouts.Footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var viewport = document.getElementById('pavilionMapViewport');
            var stage = document.getElementById('pavilionMapStage');
            var notice = document.getElementById('mapNotice');
            var mapScale = 1;
            var baseMapWidth = 0;
            var dragState = null;
            var suppressBoothClick = false;

            function showNotice(message) {
                if (!notice) {
                    return;
                }
                notice.style.display = 'block';
                notice.textContent = message;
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
                var reset = document.getElementById('mapZoomReset');
                if (reset) {
                    reset.textContent = Math.round(mapScale * 100) + '%';
                }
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

            document.querySelectorAll('.booth input[name="spaceName[]"]').forEach(function (input) {
                input.disabled = true;
            });

            document.querySelectorAll('.booth').forEach(function (booth) {
                booth.addEventListener('click', function (event) {
                    if (suppressBoothClick) {
                        event.preventDefault();
                        event.stopPropagation();
                        return;
                    }
                    event.preventDefault();
                    var input = booth.querySelector('input[name="spaceName[]"]');
                    var label = (booth.textContent || 'This booth').replace(/\s+/g, ' ').trim();
                    if (!input || input.checked) {
                        showNotice(label + ' is already booked.');
                        return;
                    }
                    showNotice(label + ' is unbooked. Sign in to select this booth and continue with booking.');
                });
            });

            var leftBtn = document.getElementById('mapScrollLeft');
            var rightBtn = document.getElementById('mapScrollRight');
            var zoomIn = document.getElementById('mapZoomIn');
            var zoomOut = document.getElementById('mapZoomOut');
            var zoomReset = document.getElementById('mapZoomReset');
            if (leftBtn) leftBtn.addEventListener('click', function () { scrollMap(-1); });
            if (rightBtn) rightBtn.addEventListener('click', function () { scrollMap(1); });
            if (zoomIn) zoomIn.addEventListener('click', function () { setMapScale(mapScale + 0.1); });
            if (zoomOut) zoomOut.addEventListener('click', function () { setMapScale(mapScale - 0.1); });
            if (zoomReset) zoomReset.addEventListener('click', function () { setMapScale(1); });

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
                    var delta = event.pageX - dragState.x;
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
        });
    </script>
</body>
</html>
