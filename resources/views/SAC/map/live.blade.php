@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .nav-wrap { padding: 15px; }
    .nav-header {
        background: #1e3a8a; color: #fff;
        padding: 15px 20px; border-radius: 12px 12px 0 0;
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    }
    .nav-header h2 { margin: 0; font-size: 20px; font-weight: 700; }
    .nav-header .live-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #22c55e; color: #fff; padding: 4px 12px;
        border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px;
    }
    .live-badge .dot {
        width: 8px; height: 8px; background: #fff; border-radius: 50%;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
    .nav-stats { display: flex; gap: 20px; font-size: 12px; color: #cbd5e1; }
    .nav-stats strong { color: #fff; }

    .nav-body {
        background: #fff; border-radius: 0 0 12px 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        padding: 15px;
    }
    .nav-controls {
        display: grid;
        grid-template-columns: 1fr 1fr auto auto;
        gap: 10px; margin-bottom: 15px;
    }
    .nav-controls .form-control {
        padding: 10px 12px; border: 1px solid #d1d5db;
        border-radius: 6px; font-size: 14px;
    }
    .nav-controls .btn {
        padding: 10px 18px; border-radius: 6px; font-weight: 600;
        font-size: 14px; cursor: pointer; border: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-primary { background: #1e3a8a; color: #fff; }
    .btn-primary:hover { background: #1e40af; }
    .btn-gold { background: #c9a227; color: #fff; }
    .btn-gold:hover { background: #b08f1f; }
    .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
    .btn-outline:hover { background: #f9fafb; }

    #map {
        height: 550px; border-radius: 8px; border: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    .route-panel {
        margin-top: 15px; padding: 15px;
        background: #eff6ff; border-left: 4px solid #1e3a8a;
        border-radius: 6px; display: none;
    }
    .route-panel.active { display: block; }
    .route-panel .route-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 10px;
    }
    .route-panel .route-header h3 { margin: 0; font-size: 16px; color: #1e3a8a; }
    .route-panel .route-total {
        background: #1e3a8a; color: #fff; padding: 4px 12px;
        border-radius: 20px; font-size: 12px; font-weight: 600;
    }
    .route-steps { list-style: none; padding: 0; margin: 0; }
    .route-steps li {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 0; border-bottom: 1px solid #dbeafe;
        font-size: 14px;
    }
    .route-steps li:last-child { border-bottom: none; }
    .route-steps .step-num {
        width: 26px; height: 26px; background: #1e3a8a; color: #fff;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; flex-shrink: 0;
    }
    .route-steps .step-info { flex: 1; }
    .route-steps .step-info strong { display: block; color: #111827; }
    .route-steps .step-info small { color: #6b7280; font-size: 11px; }

    .search-results {
        position: absolute; z-index: 1000;
        background: #fff; border: 1px solid #d1d5db; border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-height: 250px; overflow-y: auto;
        width: 300px; display: none;
    }
    .search-results.active { display: block; }
    .search-results .result-item {
        padding: 10px 12px; cursor: pointer; border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
    }
    .search-results .result-item:hover { background: #eff6ff; }
    .search-results .result-item:last-child { border-bottom: none; }

    .you-are-here {
        background: #fef3c7; border: 2px solid #f59e0b; color: #92400e;
        padding: 12px 16px; border-radius: 8px; margin-bottom: 15px;
        display: flex; align-items: center; gap: 12px;
        animation: slideDown 0.5s ease-out;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .you-are-here .icon {
        width: 40px; height: 40px; background: #f59e0b; color: #fff;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 20px; font-weight: 700;
    }
    .you-are-here strong { color: #78350f; }
    .you-are-here .hint { font-size: 12px; opacity: 0.8; }

    .waypoint-marker {
        background: #1e3a8a; color: #fff; border: 3px solid #fff;
        border-radius: 50%; width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 700;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        font-family: -apple-system, sans-serif;
    }
    .waypoint-marker.gate { background: #dc2626; }
    .waypoint-marker.junction { background: #6b7280; }
    .waypoint-marker.hall { background: #7c3aed; }
    .waypoint-marker.landmark { background: #059669; }
    .waypoint-marker.facility { background: #ea580c; }
    .waypoint-marker.you-are-here-marker {
        background: #f59e0b; animation: bounce 1s infinite;
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    .leaflet-popup-content { margin: 10px 12px; }
    .popup-title { font-weight: 700; color: #1e3a8a; margin-bottom: 4px; }
    .popup-type { font-size: 11px; color: #6b7280; text-transform: uppercase; margin-bottom: 6px; }
    .popup-actions { display: flex; gap: 6px; margin-top: 8px; }
    .popup-actions button {
        flex: 1; padding: 6px 10px; border-radius: 4px;
        border: none; font-size: 11px; font-weight: 600; cursor: pointer;
    }

    @media (max-width: 768px) {
        .nav-controls { grid-template-columns: 1fr; }
        #map { height: 400px; }
        .nav-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="nav-wrap">
    <div class="nav-header">
        <div>
            <h2>Live Navigation Map</h2>
            <div class="nav-stats">
                <span><strong id="stat-booths">—</strong> booths</span>
                <span><strong id="stat-available">—</strong> available</span>
                <span><strong id="stat-occupied">—</strong> occupied</span>
                <span id="live-clock">—</span>
            </div>
        </div>
        <span class="live-badge"><span class="dot"></span> LIVE</span>
    </div>

    <div class="nav-body">
        {{-- You are here --}}
        @if($fromWaypoint)
        <div class="you-are-here">
            <div class="icon">📍</div>
            <div>
                <strong>You are here: {{ $fromWaypoint->code }} — {{ $fromWaypoint->name }}</strong>
                <div class="hint">Scan another QR code to update your location.</div>
            </div>
        </div>
        @endif

        {{-- Controls --}}
        <div class="nav-controls" style="position: relative;">
            <input type="text" id="from-input" class="form-control" placeholder="{{ __('sac.from_placeholder') }}" value="{{ $fromWaypoint->code ?? '' }}" autocomplete="off" style="display: none;">
            <input type="text" id="to-input" class="form-control" placeholder="{{ __('sac.to_placeholder') }}" autocomplete="off">
            <div id="search-results" class="search-results"></div>
            <button class="btn btn-primary" onclick="findRoute()">{{ __('sac.route') }}</button>
            <button class="btn btn-gold" onclick="locateMe()">📍 Nichukue</button>
            <button class="btn btn-outline" onclick="resetMap()">🔄 Reset</button>
        </div>

        {{-- Map --}}
        <div id="map"></div>

        {{-- Route panel --}}
        <div class="route-panel" id="route-panel">
            <div class="route-header">
                <h3>{{ __('sac.directions') }}</h3>
                <span class="route-total" id="route-total">—</span>
            </div>
            <ul class="route-steps" id="route-steps"></ul>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function() {
    // Use pixel-coordinate system: 100 x 100 mapped to image
    const DITF_MAP = @json($mapImage);
    const FROM_CODE = @json($fromWaypoint->code ?? null);
    const FROM_ID = @json($fromWaypoint->id ?? null);

    // Map coordinate system: y=100 is top (image), Leaflet uses y=0 at bottom
    // So: leafletY = 100 - mapY
    function toLeaflet(wp) {
        return [100 - parseFloat(wp.map_y), parseFloat(wp.map_x)];
    }

    // Init map
    const map = L.map('map', {
        crs: L.CRS.Simple,
        minZoom: -1,
        maxZoom: 4,
        zoomControl: true,
        attributionControl: false,
    });

    // Bounds for ImageOverlay: [[bottom-left], [top-right]]
    const bounds = [[0, 0], [100, 100]];
    map.setView([50, 50], 1);

    let imageLayer = null;
    if (DITF_MAP) {
        imageLayer = L.imageOverlay(DITF_MAP, bounds).addTo(map);
        map.fitBounds(bounds, { padding: [20, 20] });
    }

    // State
    let waypoints = [];
    let routes = [];
    let markers = {};
    let currentRouteLine = null;
    let searchTimeout = null;
    let refreshInterval = null;

    // Icon factory
    function makeIcon(type, isYouAreHere) {
        const abbr = { gate: '⛩', junction: '⊕', hall: '🏛', landmark: '★', facility: 'ℹ' }[type] || '•';
        return L.divIcon({
            className: '',
            html: '<div class="waypoint-marker ' + type + (isYouAreHere ? ' you-are-here-marker' : '') + '">' + abbr + '</div>',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
        });
    }

    // Load data
    function loadData() {
        fetch('{{ route('live-map.data') }}')
            .then(r => r.json())
            .then(data => {
                waypoints = data.waypoints;
                routes = data.routes;

                // Update stats
                document.getElementById('stat-booths').textContent = data.stats.booths_total;
                document.getElementById('stat-available').textContent = data.stats.booths_available;
                document.getElementById('stat-occupied').textContent = data.stats.booths_occupied;

                // Draw waypoint markers
                waypoints.forEach(wp => {
                    if (!markers[wp.id]) {
                        const pos = toLeaflet(wp);
                        const isHere = wp.code === FROM_CODE;
                        const m = L.marker(pos, { icon: makeIcon(wp.type, isHere) }).addTo(map);
                        m.bindPopup(
                            '<div class="popup-title">' + wp.code + ' — ' + wp.name + '</div>' +
                            '<div class="popup-type">' + wp.type + '</div>' +
                            (wp.description ? '<div style="font-size:12px;color:#6b7280;">' + wp.description + '</div>' : '') +
                            '<div class="popup-actions">' +
                                '<button style="background:#1e3a8a;color:#fff" onclick="setDestination(\'' + wp.code + '\')">📍 Nenda hapa</button>' +
                                '<button style="background:#fff;color:#374151;border:1px solid #d1d5db" onclick="downloadQr(\'' + wp.code + '\')">📱 QR</button>' +
                            '</div>'
                        );
                        markers[wp.id] = m;
                    }
                });

                // If from waypoint set, zoom to it
                if (FROM_CODE) {
                    const fromWp = waypoints.find(w => w.code === FROM_CODE);
                    if (fromWp) {
                        map.setView(toLeaflet(fromWp), 2);
                    }
                }
            })
            .catch(err => console.error('Load data error:', err));
    }

    // Live clock
    function updateClock() {
        const now = new Date();
        document.getElementById('live-clock').textContent = now.toLocaleTimeString('en-GB');
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Refresh stats every 30s
    function startLiveRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(() => {
            fetch('{{ route('live-map.data') }}')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('stat-booths').textContent = data.stats.booths_total;
                    document.getElementById('stat-available').textContent = data.stats.booths_available;
                    document.getElementById('stat-occupied').textContent = data.stats.booths_occupied;
                });
        }, 30000);
    }

    // Search autocomplete
    const toInput = document.getElementById('to-input');
    const searchResults = document.getElementById('search-results');

    toInput.addEventListener('input', function() {
        const q = this.value.trim();
        if (searchTimeout) clearTimeout(searchTimeout);
        if (q.length < 2) {
            searchResults.classList.remove('active');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('{{ route('live-map.search') }}?q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    if (!data.results || data.results.length === 0) {
                        searchResults.classList.remove('active');
                        return;
                    }
                    searchResults.innerHTML = data.results.map(r =>
                        '<div class="result-item" onclick="pickResult(' + JSON.stringify(r).replace(/"/g, '&quot;') + ')">' + r.label + '</div>'
                    ).join('');
                    searchResults.classList.add('active');
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!searchResults.contains(e.target) && e.target !== toInput) {
            searchResults.classList.remove('active');
        }
    });

    window.pickResult = function(r) {
        toInput.value = r.type === 'booth' ? r.boothNo : r.code;
        searchResults.classList.remove('active');
    };

    // Set destination (from popup)
    window.setDestination = function(code) {
        toInput.value = code;
        findRoute();
    };

    // Download QR
    window.downloadQr = function(code) {
        window.open('{{ url('/live-map/qr') }}/' + code, '_blank');
    };

    // Find route
    window.findRoute = function() {
        const to = toInput.value.trim();
        if (!to) { alert('{{ __('sac.alert_enter_destination') }}'); return; }

        let from = document.getElementById('from-input').value.trim();
        if (!from) {
            if (FROM_CODE) from = FROM_CODE;
            else { alert('{{ __('sac.alert_enter_origin') }}'); return; }
        }

        fetch('{{ route('live-map.route') }}?from=' + encodeURIComponent(from) + '&to=' + encodeURIComponent(to))
            .then(r => r.json())
            .then(data => {
                if (!data.success) {
                    alert(data.message || '{{ __('sac.alert_no_route') }}');
                    return;
                }
                showRoute(data);
            })
            .catch(err => {
                console.error(err);
                alert('{{ __('sac.alert_network_error') }}');
            });
    };

    function showRoute(data) {
        // Clear old route
        if (currentRouteLine) map.removeLayer(currentRouteLine);

        const latlngs = data.path.map(p => toLeaflet(p.waypoint));

        currentRouteLine = L.polyline(latlngs, {
            color: '#dc2626', weight: 6, opacity: 0.85,
            dashArray: '10, 6', lineCap: 'round',
        }).addTo(map);

        map.fitBounds(currentRouteLine.getBounds(), { padding: [40, 40] });

        // Show panel
        const panel = document.getElementById('route-panel');
        const steps = document.getElementById('route-steps');
        const total = document.getElementById('route-total');

        const dist = data.total_distance;
        const mins = Math.ceil(data.total_walk_time / 60);
        total.textContent = dist + 'm · ~' + mins + ' min';

        steps.innerHTML = data.path.map((p, i) => {
            if (i === 0) {
                return '<li><div class="step-num">📍</div><div class="step-info"><strong>Anza: ' + p.waypoint.code + '</strong><small>' + p.waypoint.name + '</small></div></li>';
            }
            const last = i === data.path.length - 1;
            return '<li><div class="step-num">' + i + '</div><div class="step-info"><strong>' + (last ? '🎯 ' : '') + p.waypoint.code + '</strong><small>' + p.waypoint.name + ' — ' + Math.round(p.distance) + 'm</small></div></li>';
        }).join('');

        panel.classList.add('active');
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Locate me (simulated: uses FROM_CODE or default)
    window.locateMe = function() {
        if (!FROM_CODE) {
            alert('{{ __('sac.alert_scan_qr_first') }}');
            return;
        }
        const wp = waypoints.find(w => w.code === FROM_CODE);
        if (wp) {
            map.setView(toLeaflet(wp), 3);
        }
    };

    // Reset
    window.resetMap = function() {
        if (currentRouteLine) { map.removeLayer(currentRouteLine); currentRouteLine = null; }
        document.getElementById('route-panel').classList.remove('active');
        toInput.value = '';
        map.setView([50, 50], 1);
    };

    // Enter key on to-input
    toInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            findRoute();
        }
    });

    // Init
    loadData();
    startLiveRefresh();
})();
</script>
@endsection