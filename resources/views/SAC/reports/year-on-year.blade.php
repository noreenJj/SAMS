<x-app-layout>
    <title>{{ env('APP_NAME') }} | Year-on-Year</title>
    @include('reports.partials.report-summary-styles')
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">View Year-on-Year Report</li>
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
                        <b>Year-on-Year Report</b> compares booked booths, booked pavilions, and company registrations across exhibition years.
                    </p>
                </div>

                <div class="col-md-12">
                    <div class="sams-report-summary">
                        <div class="sams-report-summary-card">
                            <p class="value">{{ $boothsByYear->count() }}</p>
                            <p class="label">Years with Booths</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ $pavilionsByYear->count() }}</p>
                            <p class="label">Years with Pavilions</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ $companiesByYear->count() }}</p>
                            <p class="label">Years with Registrations</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered table-responsive table-striped">
                            <thead>
                                <tr>
                                    <th class="text-bold text-center">Exhibition Year</th>
                                    <th class="text-bold text-center">Booths</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($boothsByYear as $item)
                                    <tr>
                                        <td>{{ $item->year_label }}</td>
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
                                    <th class="text-bold text-center">Exhibition Year</th>
                                    <th class="text-bold text-center">Pavilions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pavilionsByYear as $item)
                                    <tr>
                                        <td>{{ $item->year_label }}</td>
                                        <td class="text-right">{{ number_format($item->count) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <table class="table table-bordered table-responsive table-striped">
                    <thead>
                        <tr>
                            <th class="text-bold text-center">Year</th>
                            <th class="text-bold text-center">Companies Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companiesByYear as $item)
                            <tr>
                                <td>{{ $item->year }}</td>
                                <td class="text-right">{{ number_format($item->count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class=" text-right text-muted">Requested on: {{ date('M d, Y h:i:s') }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
