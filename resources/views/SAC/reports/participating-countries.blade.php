<x-app-layout>
    <title>{{ env('APP_NAME') }} | Participating Countries</title>
    @include('reports.partials.report-summary-styles')
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">View Participating Countries Report</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class=" content">
        <div class="panel panel-white">
            <div class=" panel-body">
                @if(session('fail'))
                    <div class="alert alert-danger">{{ session('fail') }}</div>
                @endif
                <div class=" col-md-12">
                    <p class=" alert alert-info">
                        <i class=" icon-info22"></i>
                        <b>Participating Countries Report</b> summarises registered companies by originality or country group for {{ $year }}.
                    </p>
                </div>

                <div class="col-md-12">
                    <div class="sams-report-summary">
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($total) }}</p>
                            <p class="label">Total Registered Companies</p>
                        </div>
                        @foreach($data as $item)
                            <div class="sams-report-summary-card">
                                <p class="value">{{ number_format($item->count) }}</p>
                                <p class="label">{{ ucfirst(strtolower(str_replace('_', ' ', $item->originality))) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-responsive table-striped">
                            <thead>
                                <tr>
                                    <th class="text-bold text-center">#</th>
                                    <th class="text-bold text-center">Originality / Country Group</th>
                                    <th class="text-bold text-center">Count</th>
                                    <th class="text-bold text-center">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ ucfirst(strtolower(str_replace('_', ' ', $item->originality))) }}</td>
                                        <td class="text-right">{{ number_format($item->count) }}</td>
                                        <td class="text-right">
                                            @if($total > 0)
                                                {{ number_format(($item->count / $total) * 100, 2) }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">No data available</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">TOTAL</th>
                                    <th class="text-right">{{ number_format($total) }}</th>
                                    <th class="text-right">100%</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class=" text-right text-muted">Requested on: {{ date('M d, Y h:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
