@extends('layouts.app')

@section('title', 'Participating Countries Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Participating Countries</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Participating Countries</li>
        </ul>
    </div>
</div>

<div class="content">
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($total) }}</h1>
                    <p class="no-margin text-white">Total Registered Companies</p>
                </div>
            </div>
        </div>
        @foreach($data as $item)
            <div class="col-md-2">
                <div class="panel panel-flat">
                    <div class="panel-body text-center">
                        <h3 class="no-margin">{{ number_format($item->count) }}</h3>
                        <p class="no-margin text-muted">{{ ucfirst(strtolower(str_replace('_', ' ', $item->originality))) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Participating Countries ({{ $year }})</h5>
            <div class="heading-elements">
                <button onclick="window.print()" class="btn btn-sm btn-default"><i class="icon-printer"></i> Print</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Originality / Country Group</th>
                        <th class="text-right">Count</th>
                        <th class="text-right">Percentage</th>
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