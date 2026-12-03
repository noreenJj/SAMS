@extends('layouts.app')

@section('title', 'My Subscription')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — My Subscription</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- Current Subscription --}}
    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">
                        <i class="icon-crown"></i> Current Plan: 
                        <span class="label label-{{ $currentTier == 'BASIC' ? 'default' : ($currentTier == 'PREMIUM' ? 'warning' : 'success') }}">
                            {{ $tierConfig['name'] }}
                        </span>
                    </h5>
                    <div class="heading-elements">
                        <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-sm btn-primary">
                            <i class="icon-arrow-up"></i> Upgrade / Renew
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                @if($subscription)
                                    <tr>
                                        <th>Status</th>
                                        <td><span class="label label-success">ACTIVE</span></td>
                                    </tr>
                                    <tr>
                                        <th>Reference</th>
                                        <td><code>{{ $subscription->payment_reference }}</code></td>
                                    </tr>
                                    <tr>
                                        <th>Started</th>
                                        <td>{{ \Carbon\Carbon::parse($subscription->starts_at)->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Expires</th>
                                        <td>
                                            {{ \Carbon\Carbon::parse($subscription->expires_at)->format('d M Y') }}
                                            @php
                                                $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($subscription->expires_at), false);
                                            @endphp
                                            @if($daysLeft < 30 && $daysLeft > 0)
                                                <span class="label label-warning">{{ $daysLeft }} days left</span>
                                            @elseif($daysLeft <= 0)
                                                <span class="label label-danger">EXPIRED</span>
                                            @else
                                                <small class="text-muted">({{ $daysLeft }} days)</small>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Amount Paid</th>
                                        <td><strong>{{ number_format($subscription->amount) }} {{ $subscription->currency }}</strong></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="2">
                                            <div class="alert alert-info no-margin">
                                                <i class="icon-info22"></i> You're on <strong>FREE (Basic)</strong> plan.
                                                <a href="{{ route('exhibitor.b2b.pricing') }}">Upgrade now</a> to unlock more features.
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-semibold">Your Limits:</h6>
                            <ul style="list-style: none; padding-left: 0;">
                                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                    <i class="icon-checkmark3 text-success"></i> 
                                    Sectors: <strong>{{ $tierConfig['max_sectors'] >= 999 ? 'Unlimited' : $tierConfig['max_sectors'] }}</strong>
                                </li>
                                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                    <i class="icon-checkmark3 text-success"></i> 
                                    Matches shown: <strong>{{ $tierConfig['max_matches_shown'] >= 999 ? 'All' : $tierConfig['max_matches_shown'] }}</strong>
                                </li>
                                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                    <i class="icon-checkmark3 text-success"></i> 
                                    Contact details: <strong>{{ $tierConfig['show_contact'] ? 'Visible' : 'Hidden' }}</strong>
                                </li>
                                <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                    <i class="icon-checkmark3 text-success"></i> 
                                    Meetings this month: <strong>{{ $remainingMeetings }}</strong>
                                </li>
                                <li style="padding: 8px 0;">
                                    <i class="icon-checkmark3 text-success"></i> 
                                    Export CSV: <strong>{{ $tierConfig['export_csv'] ? 'Yes' : 'No' }}</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Subscription History --}}
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-history"></i> Subscription History</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Tier</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $sub)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($sub->created_at)->format('d M Y H:i') }}</td>
                                    <td>
                                        <span class="label label-{{ $sub->tier == 'PREMIUM' ? 'warning' : ($sub->tier == 'ENTERPRISE' ? 'success' : 'default') }}">
                                            {{ $sub->tier }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($sub->amount) }} {{ $sub->currency }}</td>
                                    <td>
                                        @if($sub->payment_status == 'PAID')
                                            <span class="label label-success">PAID</span>
                                        @elseif($sub->payment_status == 'PENDING')
                                            <span class="label label-warning">PENDING</span>
                                            <a href="{{ route('exhibitor.b2b.payment', $sub->id) }}" class="btn btn-xs btn-primary">Pay</a>
                                        @else
                                            <span class="label label-default">{{ $sub->payment_status }}</span>
                                        @endif
                                    </td>
                                    <td><code>{{ $sub->payment_reference }}</code></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No subscription history</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            {{-- Upsell --}}
            @if($currentTier === 'BASIC')
                <div class="panel panel-flat bg-warning-400">
                    <div class="panel-body text-center">
                        <i class="icon-trophy icon-3x text-white"></i>
                        <h4 class="text-white">Unlock More Features</h4>
                        <p class="text-white">Upgrade to Premium for TZS 50,000/year and get access to ALL matches with contact details.</p>
                        <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-white">
                            <i class="icon-arrow-up"></i> Upgrade Now
                        </a>
                    </div>
                </div>
            @elseif($currentTier === 'PREMIUM')
                <div class="panel panel-flat bg-success-400">
                    <div class="panel-body text-center">
                        <i class="icon-crown icon-3x text-white"></i>
                        <h4 class="text-white">Go Enterprise</h4>
                        <p class="text-white">Get featured listing, unlimited meetings, and priority support.</p>
                        <a href="{{ route('exhibitor.b2b.pricing') }}" class="btn btn-white">
                            <i class="icon-arrow-up"></i> Upgrade to Enterprise
                        </a>
                    </div>
                </div>
            @endif

            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Quick Links</h5>
                </div>
                <div class="panel-body">
                    <a href="{{ route('exhibitor.b2b.dashboard') }}" class="btn btn-block btn-default">
                        <i class="icon-home4"></i> B2B Dashboard
                    </a>
                    <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-block btn-default">
                        <i class="icon-users"></i> Find Partners
                    </a>
                    <a href="{{ route('exhibitor.b2b.analytics') }}" class="btn btn-block btn-default">
                        <i class="icon-stats-bars2"></i> Analytics
                    </a>
                    <a href="{{ route('exhibitor.b2b.edit') }}" class="btn btn-block btn-default">
                        <i class="icon-pencil"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection