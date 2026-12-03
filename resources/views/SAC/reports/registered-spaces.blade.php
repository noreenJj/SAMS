@extends('layouts.app')

@section('title', 'Registered Spaces (Indoor/Outdoor) Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Registered Spaces</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Registered Spaces</li>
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
                    <h1 class="no-margin text-white">{{ number_format($bookedBooths) }}</h1>
                    <p class="no-margin text-white">Booked Booths</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($availableBooths) }}</h1>
                    <p class="no-margin text-white">Available Booths</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Booths by Booking Status</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th class="text-right">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($boothsByStatus as $item)
                                <tr>
                                    <td>{{ $item->bookingStatus ?? 'NULL' }}</td>
                                    <td class="text-right">{{ number_format($item->count) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Booths by Category</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th class="text-right">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($boothsByCategory as $item)
                                <tr>
                                    <td>{{ $item->category_name ?? 'Uncategorized' }}</td>
                                    <td class="text-right">{{ number_format($item->count) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if($boothsByLocation->count() > 0)
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Booths by Location (Indoor/Outdoor)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Location</th>
                        <th class="text-right">Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($boothsByLocation as $item)
                        <tr>
                            <td>{{ $item->location }}</td>
                            <td class="text-right">{{ number_format($item->count) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="alert alert-info">
        <i class="icon-info22"></i> <strong>Note:</strong> Location data (indoor/outdoor) is not yet available for booths. The report shows booking status and category instead.
    </div>
    @endif
</div>
@endsection