@extends('layouts.app')

@section('title', 'Year-on-Year Comparison Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC Reports</span> — Year-on-Year Comparison</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Year-on-Year</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $boothsByYear->count() }}</h2>
                    <p class="no-margin text-white">Years with Booths</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $pavilionsByYear->count() }}</h2>
                    <p class="no-margin text-white">Years with Pavilions</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $companiesByYear->count() }}</h2>
                    <p class="no-margin text-white">Years with Registrations</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Booked Booths by Year</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Exhibition Year</th>
                                <th class="text-right">Booths</th>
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
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Booked Pavilions by Year</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Exhibition Year</th>
                                <th class="text-right">Pavilions</th>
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
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Company Registrations by Year</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th class="text-right">Companies Registered</th>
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
        </div>
    </div>
</div>
@endsection