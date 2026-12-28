<x-app-layout>
    <title>{{ env('APP_NAME') }} | Registered Spaces</title>
    @include('reports.partials.report-summary-styles')
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">View Registered Spaces Report</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class=" content">
        <div class="panel panel-white">
            <div class=" panel-body">
                <div class=" col-md-12">
                    <p class=" alert alert-info">
                        <i class=" icon-info22"></i>
                        <b>Registered Spaces Report</b> summarises booths by booking status, category, and location.
                    </p>
                </div>

                <div class="col-md-12">
                    <div class="sams-report-summary">
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($totalBooths) }}</p>
                            <p class="label">Total Booths</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($bookedBooths) }}</p>
                            <p class="label">Booked Booths</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($availableBooths) }}</p>
                            <p class="label">Available Booths</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-responsive table-striped">
                            <thead>
                                <tr>
                                    <th class="text-bold text-center">Status</th>
                                    <th class="text-bold text-center">Count</th>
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
                    <div class="col-md-6">
                        <table class="table table-bordered table-responsive table-striped">
                            <thead>
                                <tr>
                                    <th class="text-bold text-center">Category</th>
                                    <th class="text-bold text-center">Count</th>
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

                @if($boothsByLocation->count() > 0)
                    <table class="table table-bordered table-responsive table-striped">
                        <thead>
                            <tr>
                                <th class="text-bold text-center">Location</th>
                                <th class="text-bold text-center">Count</th>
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
                @else
                    <div class="alert alert-info">
                        <i class="icon-info22"></i> Location data (indoor/outdoor) is not yet available for booths. The report shows booking status and category instead.
                    </div>
                @endif

                <div class=" text-right text-muted">Requested on: {{ date('M d, Y h:i:s') }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
