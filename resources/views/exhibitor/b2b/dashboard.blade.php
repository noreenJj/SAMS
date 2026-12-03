@extends('layouts.app')

@php
    $tier = $tier ?? (auth()->user()->subscription_tier ?? 'free');
@endphp
@section('title', 'B2B Networking')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Networking Dashboard</h4>
        <div class="heading-elements">
            <a href="{{ route('exhibitor.b2b.notifications') }}" class="btn btn-sm btn-default" style="position: relative;">
                <i class="icon-bell2"></i> Notifications
                @if(($unreadNotifications ?? 0) > 0)
                    <span class="label label-danger" style="position: absolute; top: -8px; right: -8px;">{{ $unreadNotifications }}</span>
                @endif
            </a>
            <span class="label label-{{ $tier == 'BASIC' ? 'default' : ($tier == 'PREMIUM' ? 'warning' : 'success') }}">
                <i class="icon-crown"></i> {{ ucfirst(strtolower($tier)) }} Plan
            </span>
            <a href="{{ route('exhibitor.b2b.subscription') }}" class="btn btn-sm btn-default">
                <i class="icon-stats-bars2"></i> Manage
            </a>
        </div>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- BASIC Upsell Banner --}}
    @if($tier == 'BASIC')
        <div class="panel panel-flat bg-warning-300">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-9">
                        <h4><i class="icon-trophy"></i> Unlock Premium B2B Features</h4>
                        <p class="no-margin">
                            You're currently on <strong>FREE (Basic)</strong> plan. Upgrade to Premium for:
                        </p>
                        <ul style="margin-top: 10px; margin-bottom: 0;">
                            <li>✅ See <strong>ALL matches</strong> (not just 5)</li>
                            <li>✅ <strong>Contact details</strong> visible (email, phone)</li>
                            <li>✅ Up to <strong>10 meeting requests/month</strong></li>
                            <li>✅ <strong>Export CSV</strong> of matches</li>
                            <li>✅ <strong>Advanced analytics</strong></li>
                        </ul>
                    </div>
                    <div class="col-md-3 text-center">
                        <h3 class="no-margin">TZS 50,000</h3>
                        <small class="text-muted">per year</small>
                        <br><br>
                        <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-warning btn-lg">
                            <i class="icon-arrow-up"></i> Upgrade Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-user"></i> Your B2B Profile</h5>
                    <div class="heading-elements">
                        <a href="{{ route('exhibitor.b2b.edit') }}" class="btn btn-sm btn-primary">
                            <i class="icon-pencil"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr><th style="width: 40%;">Company</th><td>{{ $company->companyName }}</td></tr>
                                <tr><th>Country</th><td>{{ $company->country ?? 'Not set' }}</td></tr>
                                <tr><th>Council</th><td>{{ $company->council ?? 'Not set' }}</td></tr>
                                <tr>
                                    <th>Institution</th>
                                    <td>
                                        @if($company->institution_type == 'PUBLIC')<span class="label label-info">Public</span>
                                        @elseif($company->institution_type == 'PRIVATE')<span class="label label-success">Private</span>
                                        @elseif($company->institution_type == 'JOINT_VENTURE')<span class="label label-warning">Joint Venture</span>
                                        @else<span class="label label-default">Not Set</span>@endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-semibold">Your Sectors ({{ $mySectors->count() }}/{{ $limits['max_sectors'] >= 999 ? '∞' : $limits['max_sectors'] }})</h6>
                            @if($mySectors->count() > 0)
                                @foreach($mySectors as $sector)
                                    @if($sector->is_primary)
                                        <span class="label label-warning" style="margin: 3px;"><i class="icon-star-full2"></i> {{ $sector->sectorName }}</span>
                                    @else
                                        <span class="label label-default" style="margin: 3px;">{{ $sector->sectorName }}</span>
                                    @endif
                                @endforeach
                            @else
                                <div class="alert alert-warning" style="margin-top: 10px;">
                                    <i class="icon-warning22"></i> You haven't set sectors yet.
                                    <a href="{{ route('exhibitor.b2b.edit') }}">Set now</a>
                                </div>
                            @endif

                            @if($myBooth)
                                <hr>
                                <h6 class="text-semibold">Your Booth</h6>
                                <p class="no-margin">
                                    <strong>{{ $myBooth->boothNo }}</strong>
                                    @if($myBooth->latitude && $myBooth->longitude)
                                        <br><small class="text-muted"><i class="icon-location4"></i> {{ $myBooth->latitude }}, {{ $myBooth->longitude }}</small>
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($totalMatches) }}</h1>
                    <p class="no-margin text-white">Potential Matches</p>
                    @if($tier == 'BASIC' && $totalMatches > $limits['max_matches_shown'])
                        <p class="text-white" style="margin-top: 5px;">
                            <small><i class="icon-lock2"></i> Only {{ $limits['max_matches_shown'] }} visible</small>
                        </p>
                    @endif
                    <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-sm btn-white" style="margin-top: 10px;">
                        <i class="icon-users"></i> View Matches
                    </a>
                </div>
            </div>

            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Quick Actions</h5>
                </div>
                <div class="panel-body">
                    <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-block btn-primary"><i class="icon-users"></i> Find Partners</a>
                    <a href="{{ route('exhibitor.b2b.meeting-inbox') }}" class="btn btn-block btn-success"><i class="icon-bubbles4"></i> My Meetings</a>
                    <a href="{{ route('exhibitor.b2b.analytics') }}" class="btn btn-block btn-info"><i class="icon-stats-bars2"></i> Analytics</a>
                    <a href="{{ route('exhibitor.b2b.edit') }}" class="btn btn-block btn-default"><i class="icon-pencil"></i> Edit Profile</a>
                    <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-block btn-warning"><i class="icon-crown"></i> {{ $tier == 'BASIC' ? 'Upgrade Plan' : 'Manage Subscription' }}</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Matches --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-star-full2"></i> Top 10 Recommended Partners</h5>
            <div class="heading-elements">
                <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-sm btn-default">View All <i class="icon-arrow-right13"></i></a>
            </div>
        </div>
        <div class="panel-body">
            @if($topMatches->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Company</th>
                                <th>Match</th>
                                <th>Country</th>
                                <th>Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topMatches as $index => $match)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $match->companyName }}</strong></td>
                                    <td>
                                        @if($match->match_level == 'EXCELLENT')<span class="label label-success">{{ $match->score }}%</span>
                                        @elseif($match->match_level == 'GOOD')<span class="label label-info">{{ $match->score }}%</span>
                                        @elseif($match->match_level == 'FAIR')<span class="label label-warning">{{ $match->score }}%</span>
                                        @else<span class="label label-default">{{ $match->score }}%</span>@endif
                                    </td>
                                    <td>{{ $match->country ?? '-' }}</td>
                                    <td>
                                        @if($limits['show_contact'] && $match->companyEmail)
                                            <small>{{ $match->companyEmail }}</small>
                                        @else
                                            <small class="text-muted"><i class="icon-lock2"></i> Upgrade</small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="icon-info22"></i>
                    @if($mySectors->count() == 0)
                        Set up your B2B sectors first to get recommendations. <a href="{{ route('exhibitor.b2b.edit') }}">Set now</a>
                    @else
                        No matches yet. Add more sectors to increase your matches.
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection