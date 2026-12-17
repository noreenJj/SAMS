@extends('layouts.app')

@section('title', 'Relocated Exhibitors Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Relocated Exhibitors</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalRelocations) }}</h2>
                    <p class="no-margin text-white">Total Relocations (All Time)</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($monthlyRelocations) }}</h2>
                    <p class="no-margin text-white">This Month ({{ now()->format('F Y') }})</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-transmission"></i> Relocated Exhibitors</h5>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('reports.relocated-exhibitors') }}" class="form-inline" style="margin-bottom: 15px;">
                <input type="text" name="search" class="form-control" placeholder="Search company..." value="{{ request('search') }}">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('reports.relocated-exhibitors') }}" class="btn btn-default">Reset</a>
                <button onclick="window.print()" class="btn btn-default"><i class="icon-printer"></i> Print</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Company</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($relocations as $index => $reloc)
                            <tr>
                                <td>{{ ($relocations->currentPage() - 1) * $relocations->perPage() + $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($reloc->created_at)->format('d M Y H:i') }}</td>
                                <td><strong>{{ $reloc->companyName ?? 'N/A' }}</strong></td>
                                <td>
                                    @if($reloc->from_type == 'BOOTH')
                                        {{ \App\Models\space\booths::find($reloc->from_location)->boothNo ?? $reloc->from_location }}
                                    @else
                                        {{ $reloc->from_location }}
                                    @endif
                                </td>
                                <td>
                                    @if($reloc->to_type == 'BOOTH')
                                        {{ \App\Models\space\booths::find($reloc->to_location)->boothNo ?? $reloc->to_location }}
                                    @else
                                        {{ $reloc->to_location }}
                                    @endif
                                </td>
                                <td>{{ $reloc->reason ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No relocations recorded</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $relocations->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection