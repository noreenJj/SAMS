@extends('layouts.app')

@section('title', 'SAC Map')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Map</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC</a></li>
            <li class="active">Map</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($totalBooths) }}</h1>
                    <p class="no-margin text-white">Total Booths</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($boothsWithCoords) }}</h1>
                    <p class="no-margin text-white">Booths with Coordinates</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($pavilions->count()) }}</h1>
                    <p class="no-margin text-white">Pavilions with Coordinates</p>
                </div>
            </div>
        </div>
    </div>

    @if($boothsWithCoords < 10)
    <div class="alert alert-warning">
        <i class="icon-warning22"></i> <strong>Note:</strong> Only {{ $boothsWithCoords }} out of {{ number_format($totalBooths) }} booths have coordinates. The map shows available data only.
    </div>
    @endif

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Map — Booths & Pavilions</h5>
        </div>
        <div class="panel-body">
            <div id="map" style="height: 500px; width: 100%;"></div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Booths with Coordinates</h5>
            @if(Auth::user()->account_type == 1)
            <div class="heading-elements">
                <a href="{{ route('map.import') }}" class="btn btn-sm btn-success">
                    <i class="icon-upload"></i> Bulk Import Coordinates
                </a>
            </div>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Booth No</th>
                        <th>Size</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Company</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($booths as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->boothNo }}</td>
                            <td>{{ $item->boothSize ?? '-' }}</td>
                            <td>{{ $item->category_name ?? '-' }}</td>
                            <td>
                                @if($item->bookingStatus == 'BOOKED')
                                    <span class="label label-success">Booked</span>
                                @elseif($item->bookingStatus == 'AVAILABLE')
                                    <span class="label label-info">Available</span>
                                @else
                                    <span class="label label-default">{{ $item->bookingStatus ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td>{{ $item->companyName ?? '-' }}</td>
                            <td><small class="text-muted">{{ $item->latitude }}</small></td>
                            <td><small class="text-muted">{{ $item->longitude }}</small></td>
                            <td>
                                @if(Auth::user()->account_type == 1)
                                <a href="{{ route('map.edit-booth', $item->boothID) }}" class="btn btn-sm btn-primary">
                                    <i class="icon-pencil"></i> Edit
                                </a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">No booths with coordinates</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var mapEl = document.getElementById('map');
    if (!mapEl || typeof L === 'undefined') {
        console.error('Map element or Leaflet not available');
        return;
    }

    var map = L.map('map').setView([-6.86328640, 39.27908590], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var booths = @json($booths);
    var pavilions = @json($pavilions);

    booths.forEach(function(booth) {
        if (booth.latitude && booth.longitude) {
            var color = booth.bookingStatus === 'BOOKED' ? 'green' : 'blue';
            var marker = L.circleMarker([parseFloat(booth.latitude), parseFloat(booth.longitude)], {
                color: color,
                fillColor: color,
                fillOpacity: 0.7,
                radius: 8
            }).addTo(map);

            marker.bindPopup(
                '<strong>' + booth.boothNo + '</strong><br>' +
                'Size: ' + (booth.boothSize || 'N/A') + '<br>' +
                'Category: ' + (booth.category_name || 'N/A') + '<br>' +
                'Status: ' + (booth.bookingStatus || 'N/A') + '<br>' +
                'Company: ' + (booth.companyName || 'N/A')
            );
        }
    });

    pavilions.forEach(function(pav) {
        if (pav.latitude && pav.longitude) {
            var marker = L.circleMarker([parseFloat(pav.latitude), parseFloat(pav.longitude)], {
                color: 'red',
                fillColor: 'red',
                fillOpacity: 0.7,
                radius: 12
            }).addTo(map);

            marker.bindPopup('<strong>' + pav.pavilionName + '</strong> (Pavilion)');
        }
    });
});
</script>
@endsection