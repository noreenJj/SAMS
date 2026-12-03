@extends('layouts.app')

@section('title', 'Admin B2B Dashboard')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Admin</span> — B2B Revenue Dashboard</h4>
    </div>
</div>

<div class="content">
    {{-- Revenue Cards --}}
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">Total Revenue (PAID)</h6>
                    <h2 class="no-margin text-white">TZS {{ number_format($totalRevenue) }}</h2>
                    <small class="text-white">From active subscriptions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">Pending Revenue</h6>
                    <h2 class="no-margin text-white">TZS {{ number_format($pendingRevenue) }}</h2>
                    <small class="text-white">{{ $pendingSubscriptions }} pending subscriptions</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">This Month</h6>
                    <h2 class="no-margin text-white">TZS {{ number_format($monthlyRevenue) }}</h2>
                    <small class="text-white">{{ now()->format('F Y') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">Active Subscribers</h6>
                    <h2 class="no-margin text-white">{{ number_format($activeSubscriptions) }}</h2>
                    <small class="text-white">of {{ number_format($totalSubscriptions) }} total</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Subscription by Tier + Monthly Trend --}}
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-crown"></i> Subscriptions by Tier</h5>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tier</th>
                                <th class="text-right">Count</th>
                                <th class="text-right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($byTier as $tier)
                                <tr>
                                    <td>
                                        <span class="label label-{{ $tier->tier == 'PREMIUM' ? 'warning' : ($tier->tier == 'ENTERPRISE' ? 'success' : 'default') }}">
                                            {{ $tier->tier }}
                                        </span>
                                    </td>
                                    <td class="text-right">{{ number_format($tier->count) }}</td>
                                    <td class="text-right"><strong>TZS {{ number_format($tier->revenue) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">No subscriptions yet</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-grey-200">
                                <th>TOTAL</th>
                                <th class="text-right">{{ number_format($byTier->sum('count')) }}</th>
                                <th class="text-right">TZS {{ number_format($byTier->sum('revenue')) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-stats-bars2"></i> Monthly Revenue Trend (6 Months)</h5>
                </div>
                <div class="panel-body">
                    @php $maxRevenue = collect($monthlyTrend)->max('revenue'); @endphp
                    @foreach($monthlyTrend as $trend)
                        <div style="margin-bottom: 12px;">
                            <div class="clearfix">
                                <strong>{{ $trend['month'] }}</strong>
                                <span class="pull-right">TZS {{ number_format($trend['revenue']) }}</span>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                @php $percent = $maxRevenue > 0 ? ($trend['revenue'] / $maxRevenue) * 100 : 0; @endphp
                                <div class="progress-bar progress-bar-success" style="width: {{ $percent }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Meetings + Top Companies --}}
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-bubbles4"></i> Meeting Requests</h5>
                </div>
                <div class="panel-body text-center">
                    <h1 class="no-margin">{{ number_format($totalMeetings) }}</h1>
                    <p class="text-muted">Total Requests</p>
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-6">
                            <span class="label label-warning">{{ $pendingMeetings }} Pending</span>
                        </div>
                        <div class="col-md-6">
                            <span class="label label-success">{{ $acceptedMeetings }} Accepted</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.b2b.meetings') }}" class="btn btn-primary btn-block" style="margin-top: 15px;">
                        View All Meetings
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title"><i class="icon-star-full2"></i> Top Companies by B2B Sectors</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Company</th>
                                <th class="text-right">Sectors</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCompanies as $index => $company)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $company->companyName }}</td>
                                    <td class="text-right"><span class="label label-primary">{{ $company->sectors_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">No data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Subscriptions --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-history"></i> Recent Subscriptions</h5>
            <div class="heading-elements">
                <a href="{{ route('admin.b2b.subscriptions') }}" class="btn btn-sm btn-default">
                    View All <i class="icon-arrow-right13"></i>
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Company</th>
                        <th>Tier</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Reference</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSubscriptions as $sub)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($sub->created_at)->format('d M Y') }}</td>
                            <td>{{ $sub->companyName }}</td>
                            <td>
                                <span class="label label-{{ $sub->tier == 'PREMIUM' ? 'warning' : ($sub->tier == 'ENTERPRISE' ? 'success' : 'default') }}">
                                    {{ $sub->tier }}
                                </span>
                            </td>
                            <td>TZS {{ number_format($sub->amount) }}</td>
                            <td>
                                @if($sub->payment_status == 'PAID')
                                    <span class="label label-success">PAID</span>
                                @elseif($sub->payment_status == 'PENDING')
                                    <span class="label label-warning">PENDING</span>
                                @else
                                    <span class="label label-default">{{ $sub->payment_status }}</span>
                                @endif
                            </td>
                            <td><code>{{ $sub->payment_reference }}</code></td>
                            <td>
                                @if($sub->payment_status == 'PENDING')
                                    <form method="POST" action="{{ route('admin.b2b.verify-payment', $sub->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-success" title="Verify Payment">
                                            <i class="icon-checkmark3"></i> Verify
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No subscriptions yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection