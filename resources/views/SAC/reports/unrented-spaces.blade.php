@extends('layouts.app')

@section('title', 'Unrented Spaces Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Unrented Spaces</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalUnrented) }}</h2>
                    <p class="no-margin text-white">Unrented Spaces (Available)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">By Size</h5>
                </div>
                <table class="table">
                    <thead>
                        <tr><th>Size</th><th class="text-right">Count</th></tr>
                    </thead>
                    <tbody>
                        @forelse($bySize as $size)
                            <tr>
                                <td>{{ $size->boothSize ?? 'N/A' }}</td>
                                <td class="text-right">{{ number_format($size->count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">By Category</h5>
                </div>
                <table class="table">
                    <thead>
                        <tr><th>Category</th><th class="text-right">Count</th></tr>
                    </thead>
                    <tbody>
                        @forelse($byCategory as $cat)
                            <tr>
                                <td>{{ $cat->category_name ?? 'N/A' }}</td>
                                <td class="text-right">{{ number_format($cat->count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-grid"></i> All Unrented Spaces</h5>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('reports.unrented-spaces') }}" class="form-inline" style="margin-bottom: 15px;">
                <input type="text" name="search" class="form-control" placeholder="Booth No..." value="{{ request('search') }}">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->booth_category_id }}" {{ request('category') == $c->booth_category_id ? 'selected' : '' }}>
                            {{ $c->category_name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('reports.unrented-spaces') }}" class="btn btn-default">Reset</a>
                <button onclick="window.print()" class="btn btn-default"><i class="icon-printer"></i> Print</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Booth No</th>
                            <th>Size</th>
                            <th>Category</th>
                            <th>Cost</th>
                            <th>Pavilion</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($spaces as $index => $space)
                            <tr>
                                <td>{{ ($spaces->currentPage() - 1) * $spaces->perPage() + $index + 1 }}</td>
                                <td><strong>{{ $space->boothNo }}</strong></td>
                                <td>{{ $space->boothSize ?? '-' }}</td>
                                <td>{{ $space->category_name ?? '-' }}</td>
                                <td>{{ $space->boothCost ? number_format($space->boothCost) : '-' }}</td>
                                <td>{{ $space->pavilionName ?? '-' }}</td>
                                <td>
                                    <span class="label label-info">{{ $space->bookingStatus ?? 'AVAILABLE' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No unrented spaces</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $spaces->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection