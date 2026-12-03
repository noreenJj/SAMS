@extends('layouts.app')

@section('title', 'Main & Sub-Exhibitors Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Main & Sub-Exhibitors</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Main & Sub-Exhibitors</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($mainExhibitors) }}</h1>
                    <p class="no-margin text-white">Main Exhibitors</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($subExhibitors) }}</h1>
                    <p class="no-margin text-white">Sub-Exhibitors</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Main Exhibitors ({{ $year }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company Name</th>
                        <th>Region</th>
                        <th>Originality</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mainList as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->companyName }}</td>
                            <td>{{ $item->region ?? '-' }}</td>
                            <td>{{ $item->originality ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No main exhibitors found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Sub-Exhibitors ({{ $year }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company Name</th>
                        <th>Main Company (Parent)</th>
                        <th>Region</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subList as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->companyName }}</td>
                            <td>{{ $item->main_company_name ?? 'N/A' }}</td>
                            <td>{{ $item->region ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No sub-exhibitors found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.datatable').DataTable({
        pageLength: 25
    });
});
</script>
@endpush