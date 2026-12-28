<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="sabasaba, DITF, ground map, TanTrade">
    <meta name="description" content="Interactive Google Map of pavilions and booths at Mwalimu Nyerere International Fair Grounds.">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Ground Map | {{ env('APP_NAME') }}</title>
    @include('FrontEnd.Public_Pages.Layouts.CssDesigns')
    <style>
        .ditf-map-page {
            padding: 28px 0 40px;
        }
        .ditf-map-intro h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2933;
            margin-bottom: 8px;
        }
        .ditf-map-intro p {
            color: #5f6b76;
            max-width: 820px;
            margin-bottom: 18px;
        }
        .ditf-map-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 0.9fr);
            gap: 16px;
            align-items: stretch;
        }
        .ditf-map-canvas,
        .ditf-map-panel {
            background: #fff;
            border: 1px solid #d9e2ec;
        }
        #ditfGoogleMap {
            width: 100%;
            height: 640px;
            background: #e8eef3;
        }
        .ditf-map-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 10px 12px;
            border-top: 1px solid #d9e2ec;
            font-size: 12px;
            color: #5f6b76;
        }
        .ditf-map-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ditf-map-swatch {
            width: 16px;
            height: 12px;
            border: 2px solid rgb(0, 143, 245);
            background: rgba(0, 143, 245, 0.28);
        }
        .ditf-map-swatch.is-booked {
            border-color: #6b7280;
            background: rgba(107, 114, 128, 0.28);
        }
        .ditf-map-toolbar {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-bottom: 1px solid #d9e2ec;
        }
        .ditf-map-toolbar input {
            flex: 1;
            border: 1px solid #d9e2ec;
            padding: 8px 10px;
            font-size: 14px;
        }
        .ditf-map-toolbar input:focus {
            outline: 2px solid rgb(0, 143, 245);
            border-color: rgb(0, 143, 245);
        }
        .ditf-map-list {
            max-height: 560px;
            overflow: auto;
        }
        .ditf-map-list button {
            display: block;
            width: 100%;
            text-align: left;
            border: 0;
            border-bottom: 1px solid #eef3f7;
            background: #fff;
            padding: 10px 12px;
            cursor: pointer;
        }
        .ditf-map-list button:hover,
        .ditf-map-list button.is-active {
            background: #e8f4fe;
        }
        .ditf-map-list strong {
            display: block;
            color: #1f2933;
        }
        .ditf-map-list span {
            color: #5f6b76;
            font-size: 12px;
        }
        .ditf-map-empty {
            color: #5f6b76;
            padding: 16px;
        }
        .ditf-space-modal .modal-header {
            border-bottom: 1px solid #d9e2ec;
        }
        .ditf-space-modal .modal-title {
            font-weight: 700;
            color: #1f2933;
        }
        .ditf-map-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        .ditf-map-meta span {
            background: #f4f8fb;
            border: 1px solid #d9e2ec;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 600;
        }
        .ditf-space-modal p {
            color: #5f6b76;
        }
        .ditf-booth-list {
            max-height: 260px;
            overflow: auto;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .ditf-booth-list li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #eef3f7;
            font-size: 13px;
        }
        .ditf-space-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }
        .ditf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 120px;
            padding: 8px 16px;
            border: 0;
            background: rgb(0, 143, 245);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }
        .ditf-btn:hover {
            color: #fff;
            background: #0078d4;
        }
        .ditf-btn.is-secondary {
            background: #fff;
            color: rgb(0, 143, 245);
            border: 1px solid rgb(0, 143, 245);
        }
        .ditf-btn.is-secondary:hover {
            background: #e8f4fe;
            color: rgb(0, 143, 245);
        }
        .ditf-btn[disabled] {
            background: #9aa5b1;
            cursor: not-allowed;
        }
        @media (max-width: 991px) {
            .ditf-map-layout {
                grid-template-columns: 1fr;
            }
            #ditfGoogleMap {
                height: 420px;
            }
            .ditf-map-list {
                max-height: 280px;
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

    <div class="breadcrumbs overlay" style="background-image: url({{ asset('images/Exhibitor2.jpeg') }})">
        <div class="container">
            <div class="bread-inner">
                <div class="row">
                    <div class="col-12">
                        <h2>Ground Map</h2>
                        <ul class="bread-list">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><i class="icofont-simple-right"></i></li>
                            <li class="active">Ground Map</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="ditf-map-page">
        <div class="container">
            <div class="ditf-map-intro">
                <h2>{{ $event->event_name ?? 'Dar es Salaam International Trade Fair' }} ground map</h2>
                <p>
                    Mwalimu Nyerere International Fair Grounds, Kilwa Road, Dar es Salaam.
                    Pavilion areas are marked with rectangles. Click a pavilion rectangle to view space details.
                </p>
            </div>

            <div class="ditf-map-layout">
                <div class="ditf-map-canvas">
                    <div id="ditfGoogleMap" role="application" aria-label="SabaSaba ground map"></div>
                    <div class="ditf-map-legend">
                        <span><i class="ditf-map-swatch"></i> Unbooked space</span>
                        <span><i class="ditf-map-swatch is-booked"></i> Booked space</span>
                    </div>
                </div>
                <aside class="ditf-map-panel">
                    <div class="ditf-map-toolbar">
                        <input type="search" id="ditfPavilionSearch" placeholder="Search pavilion or booth" autocomplete="off">
                    </div>
                    <div class="ditf-map-list" id="ditfPavilionList"></div>
                </aside>
            </div>
        </div>
    </section>

    <div class="modal fade ditf-space-modal" id="ditfPavilionModal" tabindex="-1" aria-labelledby="ditfPavilionModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="ditfPavilionModalTitle">Space details</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="ditfPavilionModalBody"></div>
            </div>
        </div>
    </div>

    @include('FrontEnd.Public_Pages.Layouts.Footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.ditfMapPavilions = @json($mapPavilions);
        window.ditfMapsKey = @json($mapsKey);
        window.ditfIsAuthenticated = @json($isAuthenticated);
        window.ditfLoginUrl = @json(route('login'));
        window.ditfBookingBaseUrl = @json(url('/spaceAllocation/booking'));
        window.ditfMapInstance = null;
        window.ditfPavilionRectangles = {};
        window.ditfSelectedPavilionId = null;
        window.ditfPavilionModal = null;

        function ditfEscape(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function ditfFindPavilion(id) {
            return window.ditfMapPavilions.find(function (pavilion) {
                return pavilion.id === id;
            });
        }

        function ditfPavilionMatches(pavilion, query) {
            if (!query) {
                return true;
            }
            var boothMatch = (pavilion.booths || []).some(function (booth) {
                return String(booth.number || '').toLowerCase().indexOf(query) !== -1;
            });
            return String(pavilion.name || '').toLowerCase().indexOf(query) !== -1
                || String(pavilion.category || '').toLowerCase().indexOf(query) !== -1
                || boothMatch;
        }

        function ditfRenderPavilionList(filterText) {
            var list = document.getElementById('ditfPavilionList');
            var query = (filterText || '').toLowerCase();
            var html = '';

            window.ditfMapPavilions.forEach(function (pavilion) {
                var matches = ditfPavilionMatches(pavilion, query);
                var rectangle = window.ditfPavilionRectangles[pavilion.id];
                if (rectangle) {
                    rectangle.setVisible(matches);
                }
                if (!matches) {
                    return;
                }

                html += '<button type="button" data-pavilion-id="' + ditfEscape(pavilion.id) + '"'
                    + (window.ditfSelectedPavilionId === pavilion.id ? ' class="is-active"' : '') + '>'
                    + '<strong>' + ditfEscape(pavilion.name) + '</strong>'
                    + '<span>' + ditfEscape(pavilion.category || 'Pavilion')
                    + (pavilion.hasBooths ? ' · ' + pavilion.boothCount + (pavilion.boothCount === 1 ? ' booth' : ' booths') : ' · Open space')
                    + '</span></button>';
            });

            list.innerHTML = html || '<p class="ditf-map-empty">No pavilion matches that search.</p>';
        }

        function ditfHighlightPavilion(pavilionId) {
            Object.keys(window.ditfPavilionRectangles).forEach(function (id) {
                var rectangle = window.ditfPavilionRectangles[id];
                var selected = id === pavilionId;
                rectangle.setOptions({
                    strokeWeight: selected ? 3 : 2,
                    fillOpacity: selected ? 0.48 : 0.28
                });
            });
        }

        function ditfBookingUrl(pavilion) {
            if (window.ditfIsAuthenticated) {
                return window.ditfBookingBaseUrl + '/' + encodeURIComponent(pavilion.id);
            }
            return window.ditfLoginUrl;
        }

        function ditfSpaceDetailsHtml(pavilion) {
            var unavailable = !!pavilion.isUnavailable;
            var actionHtml = '';

            if (pavilion.hasBooths) {
                actionHtml = '<button type="button" class="ditf-btn" id="ditfViewBoothsBtn">View Booths</button>';
            } else if (unavailable) {
                actionHtml = '<button type="button" class="ditf-btn" disabled>' + ditfEscape(pavilion.statusLabel || 'Booked') + '</button>';
            } else {
                actionHtml = '<a class="ditf-btn" href="' + ditfEscape(ditfBookingUrl(pavilion)) + '">Book</a>';
            }

            return '<div class="ditf-map-meta">'
                + (pavilion.category ? '<span>' + ditfEscape(pavilion.category) + '</span>' : '')
                + (pavilion.street ? '<span>' + ditfEscape(pavilion.street) + '</span>' : '')
                + (pavilion.location ? '<span>' + ditfEscape(pavilion.location) + '</span>' : '')
                + (pavilion.size ? '<span>' + ditfEscape(pavilion.size) + ' m²</span>' : '')
                + '<span>' + ditfEscape(pavilion.statusLabel || 'Unbooked') + '</span>'
                + '<span>' + (pavilion.hasBooths ? ditfEscape(pavilion.boothCount) + (pavilion.boothCount === 1 ? ' booth' : ' booths') : 'No booths') + '</span>'
                + '</div>'
                + '<p>' + ditfEscape(pavilion.description || 'No pavilion description has been published.') + '</p>'
                + '<p>Latitude ' + ditfEscape(pavilion.latitude) + ', Longitude ' + ditfEscape(pavilion.longitude) + '</p>'
                + '<div class="ditf-space-actions">' + actionHtml
                + '<a class="ditf-btn is-secondary" target="_blank" rel="noopener" href="https://www.google.com/maps?q='
                + encodeURIComponent(pavilion.latitude + ',' + pavilion.longitude) + '">Open in Google Maps</a>'
                + '</div>';
        }

        function ditfBoothListHtml(pavilion) {
            var items = (pavilion.booths || []).map(function (booth) {
                return '<li><span><strong>' + ditfEscape(booth.number || 'Booth') + '</strong>'
                    + (booth.size ? ' · ' + ditfEscape(booth.size) + ' m²' : '')
                    + (booth.location ? ' · ' + ditfEscape(booth.location) : '')
                    + '</span><span>' + ditfEscape(booth.statusLabel || 'Unbooked') + '</span></li>';
            }).join('');

            return '<p>' + ditfEscape(pavilion.boothCount) + (pavilion.boothCount === 1 ? ' booth' : ' booths')
                + ' in ' + ditfEscape(pavilion.name) + '.</p>'
                + '<ul class="ditf-booth-list">' + (items || '<li>No booths are published for this pavilion.</li>') + '</ul>'
                + '<div class="ditf-space-actions">'
                + '<button type="button" class="ditf-btn is-secondary" id="ditfBackToSpaceBtn">Space details</button>'
                + '<a class="ditf-btn" href="' + ditfEscape(ditfBookingUrl(pavilion)) + '">Continue with booking</a>'
                + '</div>';
        }

        function ditfOpenPavilionModal(pavilion, showBooths) {
            var title = document.getElementById('ditfPavilionModalTitle');
            var body = document.getElementById('ditfPavilionModalBody');
            title.textContent = pavilion.name || 'Space details';
            body.innerHTML = showBooths ? ditfBoothListHtml(pavilion) : ditfSpaceDetailsHtml(pavilion);

            var viewBoothsBtn = document.getElementById('ditfViewBoothsBtn');
            if (viewBoothsBtn) {
                viewBoothsBtn.addEventListener('click', function () {
                    ditfOpenPavilionModal(pavilion, true);
                });
            }

            var backBtn = document.getElementById('ditfBackToSpaceBtn');
            if (backBtn) {
                backBtn.addEventListener('click', function () {
                    ditfOpenPavilionModal(pavilion, false);
                });
            }

            if (!window.ditfPavilionModal) {
                window.ditfPavilionModal = new bootstrap.Modal(document.getElementById('ditfPavilionModal'));
            }
            window.ditfPavilionModal.show();
        }

        function ditfShowPavilion(pavilionId) {
            var pavilion = ditfFindPavilion(pavilionId);
            if (!pavilion) {
                return;
            }

            window.ditfSelectedPavilionId = pavilion.id;
            ditfHighlightPavilion(pavilion.id);
            ditfRenderPavilionList(document.getElementById('ditfPavilionSearch').value);

            if (window.ditfMapInstance && pavilion.bounds) {
                window.ditfMapInstance.fitBounds(pavilion.bounds);
            }

            ditfOpenPavilionModal(pavilion, false);
        }

        function ditfRectangleStyle(pavilion) {
            var unavailable = !!pavilion.isUnavailable;
            return {
                strokeColor: unavailable ? '#6b7280' : 'rgb(0, 143, 245)',
                strokeOpacity: 0.95,
                strokeWeight: 2,
                fillColor: unavailable ? '#6b7280' : 'rgb(0, 143, 245)',
                fillOpacity: 0.28,
                clickable: true
            };
        }

        window.initDitfMap = function () {
            var mapElement = document.getElementById('ditfGoogleMap');
            if (!window.ditfMapPavilions.length) {
                mapElement.innerHTML = '<p class="ditf-map-empty">No pavilion or booth coordinates are available for the ground map.</p>';
                ditfRenderPavilionList('');
                return;
            }

            var bounds = new google.maps.LatLngBounds();
            window.ditfMapInstance = new google.maps.Map(mapElement, {
                mapTypeId: 'hybrid',
                streetViewControl: false,
                fullscreenControl: true,
                mapTypeControl: true
            });

            window.ditfMapPavilions.slice().sort(function (a, b) {
                var areaA = (a.bounds.north - a.bounds.south) * (a.bounds.east - a.bounds.west);
                var areaB = (b.bounds.north - b.bounds.south) * (b.bounds.east - b.bounds.west);
                return areaB - areaA;
            }).forEach(function (pavilion) {
                var rectangle = new google.maps.Rectangle(Object.assign({
                    bounds: pavilion.bounds,
                    map: window.ditfMapInstance
                }, ditfRectangleStyle(pavilion)));

                rectangle.addListener('click', function () {
                    ditfShowPavilion(pavilion.id);
                });
                rectangle.addListener('mouseover', function () {
                    rectangle.setOptions({ fillOpacity: 0.46, strokeWeight: 3 });
                });
                rectangle.addListener('mouseout', function () {
                    var selected = window.ditfSelectedPavilionId === pavilion.id;
                    rectangle.setOptions({
                        fillOpacity: selected ? 0.48 : 0.28,
                        strokeWeight: selected ? 3 : 2
                    });
                });

                window.ditfPavilionRectangles[pavilion.id] = rectangle;
                bounds.extend({ lat: pavilion.bounds.north, lng: pavilion.bounds.east });
                bounds.extend({ lat: pavilion.bounds.south, lng: pavilion.bounds.west });
            });

            window.ditfMapInstance.fitBounds(bounds);
            ditfRenderPavilionList('');
        };

        window.gm_authFailure = function () {
            document.getElementById('ditfGoogleMap').innerHTML = '<p class="ditf-map-empty">Google Map could not be loaded. Check the Google Maps API key and try again.</p>';
        };

        document.getElementById('ditfPavilionSearch').addEventListener('input', function (event) {
            ditfRenderPavilionList(event.target.value);
        });

        document.getElementById('ditfPavilionList').addEventListener('click', function (event) {
            var button = event.target.closest('[data-pavilion-id]');
            if (button) {
                ditfShowPavilion(button.getAttribute('data-pavilion-id'));
            }
        });

        ditfRenderPavilionList('');
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?callback=initDitfMap{{ $mapsKey ? '&key=' . urlencode($mapsKey) : '' }}">
    </script>
</body>

</html>
