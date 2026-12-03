@extends('layouts.app')

@section('title', 'SAC Reports')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Reports</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li class="active">SAC Reports</li>
        </ul>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-location4 icon-3x text-primary-400"></i>
                    <h5 class="text-semibold">Participating Countries</h5>
                    <p class="text-muted">1.1.2.7 — Domestic, Foreign, Joint Ventures</p>
                    <a href="{{ route('reports.participating-countries') }}" class="btn btn-primary">View Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-map icon-3x text-success-400"></i>
                    <h5 class="text-semibold">Regions & Councils</h5>
                    <p class="text-muted">1.1.2.8 — Companies by region/council</p>
                    <a href="{{ route('reports.regions-councils') }}" class="btn btn-success">View Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-calendar3 icon-3x text-warning-400"></i>
                    <h5 class="text-semibold">Year-on-Year</h5>
                    <p class="text-muted">1.1.2.4 — Comparison across years</p>
                    <a href="{{ route('reports.year-on-year') }}" class="btn btn-warning">View Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-users icon-3x text-info-400"></i>
                    <h5 class="text-semibold">Main & Sub-Exhibitors</h5>
                    <p class="text-muted">1.1.2.3 — Main vs sub-exhibitors</p>
                    <a href="{{ route('reports.main-sub-exhibitors') }}" class="btn btn-info">View Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-grid icon-3x text-danger-400"></i>
                    <h5 class="text-semibold">Registered Spaces</h5>
                    <p class="text-muted">1.1.2.1 — Indoor/outdoor spaces</p>
                    <a href="{{ route('reports.registered-spaces') }}" class="btn btn-danger">View Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <i class="icon-briefcase icon-3x text-grey-400"></i>
                    <h5 class="text-semibold">Applicants by Group</h5>
                    <p class="text-muted">1.1.2.2 — Grouped by sector</p>
                    <a href="{{ route('reports.applicants-by-group') }}" class="btn btn-default">View Report</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection