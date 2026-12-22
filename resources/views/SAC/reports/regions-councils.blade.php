@extends('layouts.app')

@section('title', 'Regions, Councils & Institutions Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Regions, Councils & Institutions</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Regions & Councils</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($total) }}</h1>
                    <p class="no-margin text-white">Total Companies by Region</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Regions, Councils & Institutions ({{ $year }})</h5>
            <div class="heading-elements">
                <button onclick="window.print()" class="btn btn-sm btn-default"><i class="icon-printer"></i> Print</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Region / Council</th>
                        <th class="text-right">Companies</th>
                        <th class="text-right">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->region }}</td>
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
                    <tr class="bg-grey-200">
                        <th colspan="2">TOTAL</th>
                        <th class="text-right">{{ number_format($total) }}</th>
                        <th class="text-right">100%</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.datatable').DataTable({
        pageLength: 25,
        order: [[2, 'desc']]
    });
});
</script>
@endpush