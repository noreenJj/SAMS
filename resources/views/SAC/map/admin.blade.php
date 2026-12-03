@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .aw { padding: 15px; }
    .aw-header {
        background: #1e3a8a; color: #fff; padding: 15px 20px;
        border-radius: 12px 12px 0 0;
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;
    }
    .aw-header h2 { margin: 0; font-size: 20px; font-weight: 700; }
    .aw-header .hint { font-size: 12px; color: #cbd5e1; margin-top: 4px; }
    .aw-body {
        background: #fff; border-radius: 0 0 12px 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        padding: 15px;
    }
    .aw-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 15px;
    }
    @media (max-width: 1024px) { .aw-layout { grid-template-columns: 1fr; } }

    #admin-map {
        height: 650px; border-radius: 8px; border: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    .aw-sidebar {
        display: flex; flex-direction: column; gap: 15px;
        max-height: 650px; overflow-y: auto;
    }

    .aw-panel {
        background: #f9fafb; border: 1px solid #e5e7eb;
        border-radius: 8px; padding: 12px;
    }
    .aw-panel h3 {
        font-size: 14px; font-weight: 700; color: #1e3a8a;
        margin: 0 0 10px; display: flex; justify-content: space-between; align-items: center;
    }
    .aw-panel h3 .count {
        background: #1e3a8a; color: #fff; padding: 2px 8px;
        border-radius: 10px; font-size: 11px;
    }

    .aw-item {
        display: flex; align-items: center; gap: 8px;
        padding: 8px; background: #fff; border-radius: 4px;
        margin-bottom: 6px; cursor: pointer;
        border: 1px solid #e5e7eb; transition: all 0.15s;
        font-size: 13px;
    }
    .aw-item:hover { border-color: #1e3a8a; background: #eff6ff; }
    .aw-item.active { border-color: #1e3a8a; background: #eff6ff; }
    .aw-item .wp-badge {
        width: 24px; height: 24px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 11px; font-weight: 700; flex-shrink: 0;
    }
    .wp-badge.gate { background: #dc2626; }
    .wp-badge.junction { background: #6b7280; }
    .wp-badge.hall { background: #7c3aed; }
    .wp-badge.landmark { background: #059669; }
    .wp-badge.facility { background: #ea580c; }
    .aw-item .wp-info { flex: 1; min-width: 0; }
    .aw-item .wp-info strong { display: block; color: #111827; font-size: 12px; }
    .aw-item .wp-info small { color: #6b7280; font-size: 11px; }
    .aw-item .wp-coords {
        font-family: monospace; font-size: 10px; color: #9ca3af;
        white-space: nowrap;
    }

    .aw-btn {
        padding: 8px 14px; border-radius: 6px; border: none;
        font-weight: 600; font-size: 13px; cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px;
        transition: all 0.15s;
    }
    .btn-primary { background: #1e3a8a; color: #fff; }
    .btn-primary:hover { background: #1e40af; }
    .btn-gold { background: #c9a227; color: #fff; }
    .btn-gold:hover { background: #b08f1f; }
    .btn-danger { background: #dc2626; color: #fff; }
    .btn-danger:hover { background: #b91c1c; }
    .btn-outline { background: #fff; color: #374151; border: 1px solid #d1d5db; }
    .btn-outline:hover { background: #f9fafb; }
    .btn-sm { padding: 4px 10px; font-size: 11px; }

    .aw-item .delete-btn {
        background: #fef2f2; color: #dc2626; border: none;
        width: 24px; height: 24px; border-radius: 50%;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }
    .aw-item .delete-btn:hover { background: #fee2e2; }

    /* Modal */
    .aw-modal {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5); z-index: 9999;
        display: none; align-items: center; justify-content: center;
    }
    .aw-modal.active { display: flex; }
    .aw-modal-content {
        background: #fff; border-radius: 12px; padding: 25px;
        max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;
    }
    .aw-modal-content h3 { margin: 0 0 20px; color: #1e3a8a; }
    .aw-modal-content label {
        display: block; margin-bottom: 4px; font-size: 12px;
        font-weight: 600; color: #374151;
    }
    .aw-modal-content input, .aw-modal-content select, .aw-modal-content textarea {
        width: 100%; padding: 8px 10px; border: 1px solid #d1d5db;
        border-radius: 6px; margin-bottom: 12px; font-size: 13px;
    }
    .aw-modal-actions {
        display: flex; gap: 8px; justify-content: flex-end; margin-top: 15px;
    }

    .aw-stats {
        display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;
    }
    .aw-stat {
        background: #eff6ff; padding: 10px; border-radius: 6px;
        border-left: 3px solid #1e3a8a;
    }
    .aw-stat strong { display: block; font-size: 20px; color: #1e3a8a; }
    .aw-stat span { font-size: 11px; color: #6b7280; }

    .dragging { cursor: grabbing !important; }
    .leaflet-marker-draggable { cursor: grab; }
</style>

<div class="aw">
    <div class="aw-header">
        <div>
            <h2>🗺️ Map Editor — Admin</h2>
            <div class="hint">{{ __('sac.map_admin_hint') }}</div>
        </div>
        <div style="display:flex;gap:8px;">
            <button class="aw-btn btn-gold btn-sm" onclick="assignBooths()">🎯 Assign Booths</button>
            <button class="aw-btn btn-primary btn-sm" onclick="window.open('{{ route('live-map.admin.qr-batch') }}', '_blank')">📱 Print QR</button>
            <button class="aw-btn btn-outline btn-sm" onclick="location.reload()">🔄 Refresh</button>
        </div>
    </div>

    <div class="aw-body">
        <div class="aw-layout">
            <div>
                <div id="admin-map"></div>
                <div id="save-status" style="text-align:center; margin-top:10px; font-size:12px; color:#6b7280;"></div>
            </div>

            <div class="aw-sidebar">
                {{-- Stats --}}
                <div class="aw-panel">
                    <h3>📊 Stats</h3>
                    <div class="aw-stats">
                        <div class="aw-stat"><strong id="stat-wp">—</strong><span>Waypoints</span></div>
                        <div class="aw-stat"><strong id="stat-route">—</strong><span>Routes</span></div>
                        <div class="aw-stat"><strong id="stat-booth">—</strong><span>Booths</span></div>
                        <div class="aw-stat"><strong id="stat-assigned">—</strong><span>Assigned</span></div>
                    </div>
                </div>

                {{-- Add waypoint --}}
                <div class="aw-panel">
                    <h3>➕ Add Waypoint</h3>
                    <button class="aw-btn btn-primary" style="width:100%;" onclick="openAddModal()">➕ New Waypoint</button>
                </div>

                {{-- Waypoint list --}}
                <div class="aw-panel">
                    <h3>📍 Waypoints <span class="count" id="wp-count">—</span></h3>
                    <input type="text" id="wp-search" placeholder="Filter waypoints..." style="width:100%;padding:6px;border:1px solid #d1d5db;border-radius:4px;margin-bottom:8px;font-size:12px;">
                    <div id="wp-list"></div>
                </div>

                {{-- Routes --}}
                <div class="aw-panel">
                    <h3>🔗 Routes <span class="count" id="rt-count">—</span></h3>
                    <div id="rt-list" style="max-height:200px;overflow-y:auto;"></div>
                    <button class="aw-btn btn-outline btn-sm" style="width:100%;margin-top:8px;" onclick="openRouteModal()">➕ Add Route</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add/Edit Waypoint Modal --}}
<div class="aw-modal" id="waypoint-modal">
    <div class="aw-modal-content">
        <h3 id="wp-modal-title">Add Waypoint</h3>
        <input type="hidden" id="wp-id">
        <label>Code *</label>
        <input type="text" id="wp-code" placeholder="GATE-04" required>
        <label>Name *</label>
        <input type="text" id="wp-name" placeholder="East Gate" required>
        <label>Type *</label>
        <select id="wp-type">
            <option value="gate">Gate</option>
            <option value="junction">Junction</option>
            <option value="hall">Hall</option>
            <option value="landmark">Landmark</option>
            <option value="facility">Facility</option>
        </select>
        <label>Description</label>
        <textarea id="wp-desc" rows="2"></textarea>
        <label>X (0-100) *</label>
        <input type="number" id="wp-x" step="0.01" min="0" max="100">
        <label>Y (0-100) *</label>
        <input type="number" id="wp-y" step="0.01" min="0" max="100">
        <label style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" id="wp-active" checked style="width:auto;margin:0;"> Active
        </label>
        <div class="aw-modal-actions">
            <button class="aw-btn btn-outline" onclick="closeModal('waypoint-modal')">Cancel</button>
            <button class="aw-btn btn-primary" onclick="saveWaypoint()">Save</button>
        </div>
    </div>
</div>

{{-- Add Route Modal --}}
<div class="aw-modal" id="route-modal">
    <div class="aw-modal-content">
        <h3>Add Route</h3>
        <label>From *</label>
        <select id="rt-from"></select>
        <label>To *</label>
        <select id="rt-to"></select>
        <label>Distance (meters) *</label>
        <input type="number" id="rt-distance" min="1" step="1" placeholder="100">
        <div class="aw-modal-actions">
            <button class="aw-btn btn-outline" onclick="closeModal('route-modal')">Cancel</button>
            <button class="aw-btn btn-primary" onclick="saveRoute()">Save</button>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function() {
    const DITF_MAP = @json($mapImage);
    const CSRF = '{{ csrf_token() }}';
    const BASE = '{{ url("/admin/live-map") }}';

    function toLeaflet(wp) {
        return [100 - parseFloat(wp.map_y), parseFloat(wp.map_x)];
    }
    function fromLeaflet(latlng) {
        return { map_x: latlng.lng, map_y: 100 - latlng.lat };
    }

    const map = L.map('admin-map', {
        crs: L.CRS.Simple,
        minZoom: -1,
        maxZoom: 4,
        attributionControl: false,
    });
    const bounds = [[0, 0], [100, 100]];

    if (DITF_MAP) {
        L.imageOverlay(DITF_MAP, bounds).addTo(map);
    }
    map.fitBounds(bounds, { padding: [20, 20] });

    let waypoints = [];
    let routes = [];
    let markers = {};
    let activeId = null;

    function makeIcon(type, active) {
        const abbr = { gate: '⛩', junction: '⊕', hall: '🏛', landmark: '★', facility: 'ℹ' }[type] || '•';
        return L.divIcon({
            className: '',
            html: '<div class="waypoint-marker ' + type + (active ? ' you-are-here-marker' : '') + '" style="background:' + getColor(type) + ';color:#fff;border:3px solid #fff;border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;box-shadow:0 2px 6px rgba(0,0,0,0.3);">' + abbr + '</div>',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
        });
    }
    function getColor(type) {
        return { gate: '#dc2626', junction: '#6b7280', hall: '#7c3aed', landmark: '#059669', facility: '#ea580c' }[type] || '#1e3a8a';
    }

    function loadWaypoints() {
        fetch('{{ route('live-map.data') }}')
            .then(r => r.json())
            .then(data => {
                // Update stats
                document.getElementById('stat-wp').textContent = data.waypoints.length;
                document.getElementById('stat-route').textContent = data.routes.length;
                document.getElementById('stat-booth').textContent = data.stats.booths_total;

                fetch(BASE + '/routes').then(r => r.json()).then(rt => {
                    routes = rt.routes || [];
                    document.getElementById('stat-route').textContent = routes.length;
                    renderRouteList();
                });

                // Fetch assigned count
                fetch('{{ route('live-map.data') }}?assigned=1').then(r => r.json()).catch(() => {});

                waypoints = data.waypoints;
                document.getElementById('wp-count').textContent = waypoints.length;

                // Clear old markers
                Object.values(markers).forEach(m => map.removeLayer(m));
                markers = {};

                waypoints.forEach(wp => {
                    const pos = toLeaflet(wp);
                    const marker = L.marker(pos, {
                        icon: makeIcon(wp.type, wp.id === activeId),
                        draggable: true,
                    }).addTo(map);

                    marker.on('dragend', function(e) {
                        const newPos = fromLeaflet(marker.getLatLng());
                        savePosition(wp.id, newPos.map_x, newPos.map_y);
                    });

                    marker.bindPopup(
                        '<div style="font-weight:700;color:#1e3a8a;">' + wp.code + '</div>' +
                        '<div style="font-size:12px;color:#6b7280;">' + wp.name + '</div>' +
                        '<button onclick="editWaypoint(' + wp.id + ')" style="margin-top:6px;padding:4px 10px;background:#1e3a8a;color:#fff;border:none;border-radius:4px;font-size:11px;cursor:pointer;">✏️ Edit</button>'
                    );

                    marker.on('click', () => { activeId = wp.id; renderList(); });

                    markers[wp.id] = marker;
                });

                renderList();
            });
    }

    function savePosition(id, x, y) {
        const status = document.getElementById('save-status');
        status.textContent = 'Saving...';
        status.style.color = '#c9a227';

        fetch(BASE + '/waypoints/' + id + '/position', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
            },
            body: JSON.stringify({ map_x: parseFloat(x).toFixed(2), map_y: parseFloat(y).toFixed(2) }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                status.textContent = '✓ Saved at ' + new Date().toLocaleTimeString();
                status.style.color = '#059669';
                setTimeout(() => status.textContent = '', 2000);

                // Update local
                const wp = waypoints.find(w => w.id === id);
                if (wp) { wp.map_x = parseFloat(x); wp.map_y = parseFloat(y); }
                renderList();
            } else {
                status.textContent = '❌ Save failed';
                status.style.color = '#dc2626';
            }
        })
        .catch(err => {
            console.error(err);
            status.textContent = '❌ Network error';
            status.style.color = '#dc2626';
        });
    }

    function renderList() {
        const filter = (document.getElementById('wp-search').value || '').toLowerCase();
        const list = document.getElementById('wp-list');
        list.innerHTML = '';

        waypoints
            .filter(w => !filter || w.code.toLowerCase().includes(filter) || w.name.toLowerCase().includes(filter))
            .forEach(w => {
                const div = document.createElement('div');
                div.className = 'aw-item' + (w.id === activeId ? ' active' : '');
                div.innerHTML =
                    '<div class="wp-badge ' + w.type + '">' + w.code.substring(0, 2) + '</div>' +
                    '<div class="wp-info">' +
                        '<strong>' + w.code + '</strong>' +
                        '<small>' + w.name + '</small>' +
                    '</div>' +
                    '<div class="wp-coords">' + parseFloat(w.map_x).toFixed(1) + ',' + parseFloat(w.map_y).toFixed(1) + '</div>' +
                    '<button class="delete-btn" onclick="deleteWaypoint(event, ' + w.id + ')" title="Delete">×</button>';
                div.onclick = (e) => {
                    if (e.target.classList.contains('delete-btn')) return;
                    activeId = w.id;
                    map.setView(toLeaflet(w), 3);
                    markers[w.id].openPopup();
                    renderList();
                };
                list.appendChild(div);
            });
    }

    function renderRouteList() {
        const list = document.getElementById('rt-list');
        if (!routes || routes.length === 0) {
            list.innerHTML = '<div style="text-align:center;padding:20px;color:#9ca3af;font-size:12px;">No routes yet</div>';
            return;
        }
        list.innerHTML = routes.map(r =>
            '<div class="aw-item" style="cursor:default;">' +
                '<div class="wp-info">' +
                    '<strong>' + r.from_code + ' ↔ ' + r.to_code + '</strong>' +
                    '<small>' + Math.round(r.distance_meters) + 'm</small>' +
                '</div>' +
                '<button class="delete-btn" onclick="deleteRoute(event, ' + r.id + ')">×</button>' +
            '</div>'
        ).join('');
    }

    // Add/Edit waypoint
    window.openAddModal = function() {
        document.getElementById('wp-modal-title').textContent = 'Add Waypoint';
        document.getElementById('wp-id').value = '';
        document.getElementById('wp-code').value = '';
        document.getElementById('wp-name').value = '';
        document.getElementById('wp-type').value = 'junction';
        document.getElementById('wp-desc').value = '';
        document.getElementById('wp-x').value = '50';
        document.getElementById('wp-y').value = '50';
        document.getElementById('wp-active').checked = true;
        document.getElementById('waypoint-modal').classList.add('active');
    };

    window.editWaypoint = function(id) {
        const wp = waypoints.find(w => w.id === id);
        if (!wp) return;
        document.getElementById('wp-modal-title').textContent = 'Edit Waypoint';
        document.getElementById('wp-id').value = wp.id;
        document.getElementById('wp-code').value = wp.code;
        document.getElementById('wp-name').value = wp.name;
        document.getElementById('wp-type').value = wp.type;
        document.getElementById('wp-desc').value = wp.description || '';
        document.getElementById('wp-x').value = wp.map_x;
        document.getElementById('wp-y').value = wp.map_y;
        document.getElementById('wp-active').checked = true;
        document.getElementById('waypoint-modal').classList.add('active');
    };

    window.saveWaypoint = function() {
        const id = document.getElementById('wp-id').value;
        const payload = {
            code: document.getElementById('wp-code').value.trim(),
            name: document.getElementById('wp-name').value.trim(),
            type: document.getElementById('wp-type').value,
            description: document.getElementById('wp-desc').value.trim(),
            map_x: parseFloat(document.getElementById('wp-x').value),
            map_y: parseFloat(document.getElementById('wp-y').value),
            is_active: document.getElementById('wp-active').checked ? 1 : 0,
        };

        if (!payload.code || !payload.name) { alert('Code na Name zinahitajika'); return; }

        const url = id ? BASE + '/waypoints/' + id : BASE + '/waypoints';
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal('waypoint-modal');
                loadWaypoints();
            } else {
                alert('Error: ' + (data.message || 'Save failed'));
            }
        })
        .catch(err => alert('Network error'));
    };

    window.deleteWaypoint = function(e, id) {
        e.stopPropagation();
        if (!confirm('Delete waypoint hii? Routes zote zinazohusiana zitafutwa.')) return;
        fetch(BASE + '/waypoints/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF } })
            .then(r => r.json())
            .then(() => loadWaypoints());
    };

    // Routes modal
    window.openRouteModal = function() {
        const from = document.getElementById('rt-from');
        const to = document.getElementById('rt-to');
        from.innerHTML = waypoints.map(w => '<option value="' + w.id + '">' + w.code + ' — ' + w.name + '</option>').join('');
        to.innerHTML = from.innerHTML;
        document.getElementById('rt-distance').value = '100';
        document.getElementById('route-modal').classList.add('active');
    };

    window.saveRoute = function() {
        const payload = {
            from_waypoint_id: parseInt(document.getElementById('rt-from').value),
            to_waypoint_id: parseInt(document.getElementById('rt-to').value),
            distance_meters: parseFloat(document.getElementById('rt-distance').value),
        };
        if (payload.from_waypoint_id === payload.to_waypoint_id) { alert('From na To haziwezi kufanana'); return; }

        fetch(BASE + '/routes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal('route-modal');
                loadWaypoints();
            } else {
                alert(data.message || 'Error');
            }
        });
    };

    window.deleteRoute = function(e, id) {
        e.stopPropagation();
        if (!confirm('Delete route hii?')) return;
        fetch(BASE + '/routes/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF } })
            .then(() => loadWaypoints());
    };

    // Assign booths
    window.assignBooths = function() {
        if (!confirm('Assign 2,737 booths kwa nearest waypoint? (Hii inaweza kuchukua sekunde 30-60)')) return;

        const btn = event.target;
        btn.disabled = true;
        btn.textContent = '⏳ Assigning...';

        fetch(BASE + '/assign-booths', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF } })
            .then(r => r.json())
            .then(data => {
                alert(data.message || 'Done');
                btn.disabled = false;
                btn.textContent = '🎯 Assign Booths';
                loadWaypoints();
            })
            .catch(err => {
                alert('Error: ' + err.message);
                btn.disabled = false;
                btn.textContent = '🎯 Assign Booths';
            });
    };

    window.closeModal = function(id) {
        document.getElementById(id).classList.remove('active');
    };

    document.getElementById('wp-search').addEventListener('input', renderList);

    // Init
    loadWaypoints();
})();
</script>
@endsection