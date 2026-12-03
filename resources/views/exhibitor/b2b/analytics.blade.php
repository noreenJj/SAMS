@extends('layouts.app')

@section('title', 'B2B Analytics')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Analytics</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalPotentialMatches) }}</h2>
                    <p class="no-margin text-white">Potential Partners</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $mySectorsStats ? count($mySectorsStats) : 0 }}</h2>
                    <p class="no-margin text-white">Your Sectors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($countryDistribution->count()) }}</h2>
                    <p class="no-margin text-white">Countries</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($sectorDistribution->count()) }}</h2>
                    <p class="no-margin text-white">Active Sectors</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- My Sectors Stats --}}
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-stars"></i> Your Sectors — Potential Partners</h5>
                </div>
                <div class="panel-body">
                    @if($mySectorsStats && count($mySectorsStats) > 0)
                        @foreach($mySectorsStats as $stat)
                            <div style="margin-bottom: 15px;">
                                <div class="clearfix">
                                    <strong>{{ $stat->sectorName }}</strong>
                                    <span class="pull-right text-muted">{{ $stat->count }} companies</span>
                                </div>
                                <div class="progress" style="height: 8px; margin-bottom: 0;">
                                    @php
                                        $maxCount = collect($mySectorsStats)->max('count');
                                        $percent = $maxCount > 0 ? ($stat->count / $maxCount) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar progress-bar-primary" style="width: {{ $percent }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">{{ __('b2b.no_sectors_title') }} <a href="{{ route('exhibitor.b2b.edit') }}">{{ __('b2b.set_up_now') }}</a></p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Institution Distribution --}}
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-office"></i> Institution Types</h5>
                </div>
                <div class="panel-body">
                    @php
                        $instTotal = $institutionDistribution->sum('count');
                    @endphp
                    @foreach($institutionDistribution as $inst)
                        <div style="margin-bottom: 15px;">
                            <div class="clearfix">
                                <strong>{{ ucfirst(strtolower(str_replace('_', ' ', $inst->institution_type))) }}</strong>
                                <span class="pull-right text-muted">{{ number_format($inst->count) }}</span>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                @php
                                    $percent = $instTotal > 0 ? ($inst->count / $instTotal) * 100 : 0;
                                @endphp
                                <div class="progress-bar progress-bar-success" style="width: {{ $percent }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Sector Distribution --}}
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-briefcase"></i> Top 15 Sectors</h5>
                </div>
                <div class="panel-body">
                    @php
                        $maxSector = $sectorDistribution->max('count');
                    @endphp
                    @foreach($sectorDistribution as $sector)
                        <div style="margin-bottom: 10px;">
                            <div class="clearfix">
                                <strong style="font-size: 13px;">{{ $sector->sectorName }}</strong>
                                <span class="pull-right text-muted">{{ $sector->count }}</span>
                            </div>
                            <div class="progress" style="height: 6px; margin-bottom: 0;">
                                @php
                                    $percent = $maxSector > 0 ? ($sector->count / $maxSector) * 100 : 0;
                                @endphp
                                <div class="progress-bar progress-bar-info" style="width: {{ $percent }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Country Distribution --}}
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-location4"></i> Top 10 Countries</h5>
                </div>
                <div class="panel-body">
                    @if($countryDistribution->count() > 0)
                        @php
                            $maxCountry = $countryDistribution->max('count');
                        @endphp
                        @foreach($countryDistribution as $country)
                            <div style="margin-bottom: 10px;">
                                <div class="clearfix">
                                    <strong style="font-size: 13px;">{{ $country->country }}</strong>
                                    <span class="pull-right text-muted">{{ $country->count }}</span>
                                </div>
                                <div class="progress" style="height: 6px; margin-bottom: 0;">
                                    @php
                                        $percent = $maxCountry > 0 ? ($country->count / $maxCountry) * 100 : 0;
                                    @endphp
                                    <div class="progress-bar progress-bar-warning" style="width: {{ $percent }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">{{ __('b2b.no_country_data') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-body text-center">
            <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-primary btn-lg">
                <i class="icon-users"></i> View All Matches ({{ number_format($totalPotentialMatches) }})
            </a>
            <a href="{{ route('exhibitor.b2b.dashboard') }}" class="btn btn-default btn-lg">
                <i class="icon-arrow-left13"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection