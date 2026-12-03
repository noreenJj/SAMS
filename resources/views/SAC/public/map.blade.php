<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DITF Map — Find Exhibitors</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 0; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 5px 0 0; opacity: 0.9; }
        #map { height: 600px; width: 100%; border-radius: 8px; }
        .stats-card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; margin-bottom: 15px; }
        .stats-card h3 { margin: 0; color: #667eea; font-size: 32px; }
        .stats-card p { margin: 5px 0 0; color: #666; }
        .search-bar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 15px; }
        .booth-list { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-height: 600px; overflow-y: auto; }
        .booth-item { padding: 10px; border-bottom: 1px solid #eee; cursor: pointer; }
        .booth-item:hover { background: #f9f9f9; }
        .booth-item:last-child { border-bottom: none; }
        .badge-booked { background: #28a745; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .badge-available { background: #17a2b8; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .badge-other { background: #6c757d; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="glyphicon glyphicon-map-marker"></i> DITF Interactive Map</h1>
            <p>{{ __('sac.search_map_subtitle') }}</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ number_format($totalBooths) }}</h3>
                    <p>Total Booths</p>
                </div>
                <div class="stats-card">
                    <h3>{{ number_format($boothsWithCoords) }}</h3>
                    <p>Mapped Booths</p>
                </div>
                <div class="stats-card">
                    <h3>{{ number_format($pavilions->count()) }}</h3>
                    <p>Pavilions</p>
                </div>

                <div class="search-bar">
                    <form method="GET" action="{{ route('public.search') }}">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search exhibitor..." required minlength="2">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-search"></i></button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div id="map"></div>
            </div>

            <div class="col-md-3">
                <div class="booth-list">
                    <h4><i class="glyphicon glyphicon-list"></i> Booths ({{ $boothsWithCoords }})</h4>
                    @forelse($booths as $booth)
                        <div class="booth-item" onclick="focusBooth({{ $booth->latitude }}, {{ $booth->longitude }}, '{{ addslashes($booth->boothNo) }}')">
                            <strong>{{ $booth->boothNo }}</strong>
                            @if($booth->bookingStatus == 'BOOKED' || $booth->bookingStatus == 'RESERVED')
                                <span class="badge-booked">Booked</span>
                            @elseif($booth->bookingStatus == 'AVAILABLE' || $booth->bookingStatus == 'UNRESERVED')
                                <span class="badge-available">Available</span>
                            @else
                                <span class="badge-other">{{ $booth->bookingStatus ?? 'N/A' }}</span>
                            @endif
                            <br>
                            <small class="text-muted">{{ $booth->companyName ?? 'No company' }}</small>
                            @if($booth->category_name)
                                <br><small class="text-muted">{{ $booth->category_name }}</small>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">No booths with coordinates</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([-6.86328640, 39.27908590], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var markers = {};

        var booths = @json($booths);
        var pavilions = @json($pavilions);

        booths.forEach(function(booth) {
            if (booth.latitude && booth.longitude) {
                var color = (booth.bookingStatus === 'BOOKED' || booth.bookingStatus === 'RESERVED') ? 'green' : 'blue';
                var marker = L.circleMarker([parseFloat(booth.latitude), parseFloat(booth.longitude)], {
                    color: color,
                    fillColor: color,
                    fillOpacity: 0.7,
                    radius: 10
                }).addTo(map);

                marker.bindPopup(
                    '<strong>' + booth.boothNo + '</strong><br>' +
                    'Company: ' + (booth.companyName || 'N/A') + '<br>' +
                    'Category: ' + (booth.category_name || 'N/A') + '<br>' +
                    'Status: ' + (booth.bookingStatus || 'N/A')
                );

                markers[booth.boothNo] = marker;
            }
        });

        pavilions.forEach(function(pav) {
            if (pav.latitude && pav.longitude) {
                L.circleMarker([parseFloat(pav.latitude), parseFloat(pav.longitude)], {
                    color: 'red',
                    fillColor: 'red',
                    fillOpacity: 0.7,
                    radius: 15
                }).addTo(map).bindPopup('<strong>' + pav.pavilionName + '</strong> (Pavilion)');
            }
        });

        function focusBooth(lat, lng, boothNo) {
            map.setView([lat, lng], 19);
            if (markers[boothNo]) {
                markers[boothNo].openPopup();
            }
        }
    </script>
</body>
</html>