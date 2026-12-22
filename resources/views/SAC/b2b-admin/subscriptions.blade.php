@extends('layouts.app')

@section('title', 'B2B Subscriptions')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Admin</span> — B2B Subscriptions</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">Total Revenue (PAID)</h6>
                    <h2 class="no-margin text-white">TZS {{ number_format($totalRevenue) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body">
                    <h6 class="no-margin text-white">Pending Revenue</h6>
                    <h2 class="no-margin text-white">TZS {{ number_format($pendingRevenue) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">All Subscriptions</h5>
            <div class="heading-elements">
                <a href="{{ route('admin.b2b.dashboard') }}" class="btn btn-sm btn-default">
                    <i class="icon-arrow-left13"></i> Back to Dashboard
                </a>
            </div>
        </div>
        <div class="panel-body">
            {{-- Filters --}}
            <form method="GET" action="{{ route('admin.b2b.subscriptions') }}" class="form-inline" style="margin-bottom: 15px;">
                <input type="text" name="search" class="form-control" placeholder="Company or reference..." value="{{ request('search') }}">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>PAID</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                    <option value="EXPIRED" {{ request('status') == 'EXPIRED' ? 'selected' : '' }}>EXPIRED</option>
                </select>
                <select name="tier" class="form-control">
                    <option value="">All Tiers</option>
                    <option value="BASIC" {{ request('tier') == 'BASIC' ? 'selected' : '' }}>Basic</option>
                    <option value="PREMIUM" {{ request('tier') == 'PREMIUM' ? 'selected' : '' }}>Premium</option>
                    <option value="ENTERPRISE" {{ request('tier') == 'ENTERPRISE' ? 'selected' : '' }}>Enterprise</option>
                </select>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" placeholder="From">
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" placeholder="To">
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('admin.b2b.subscriptions') }}" class="btn btn-default">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Company</th>
                            <th>Tier</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $index => $sub)
                            <tr>
                                <td>{{ ($subscriptions->currentPage() - 1) * $subscriptions->perPage() + $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($sub->created_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <strong>{{ $sub->companyName }}</strong>
                                    <br><small class="text-muted">{{ $sub->companyEmail }}</small>
                                </td>
                                <td>
                                    <span class="label label-{{ $sub->tier == 'PREMIUM' ? 'warning' : ($sub->tier == 'ENTERPRISE' ? 'success' : 'default') }}">
                                        {{ $sub->tier }}
                                    </span>
                                </td>
                                <td><strong>TZS {{ number_format($sub->amount) }}</strong></td>
                                <td>
                                    @if($sub->payment_status == 'PAID')
                                        <span class="label label-success">PAID</span>
                                    @elseif($sub->payment_status == 'PENDING')
                                        <span class="label label-warning">PENDING</span>
                                    @elseif($sub->payment_status == 'CANCELLED')
                                        <span class="label label-danger">CANCELLED</span>
                                    @else
                                        <span class="label label-default">{{ $sub->payment_status }}</span>
                                    @endif
                                </td>
                                <td><code>{{ $sub->payment_reference }}</code></td>
                                <td>
                                    @if($sub->expires_at)
                                        {{ \Carbon\Carbon::parse($sub->expires_at)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sub->payment_status == 'PENDING')
                                        <form method="POST" action="{{ route('admin.b2b.verify-payment', $sub->id) }}" style="display: inline;" onsubmit="return confirm('Verify payment for {{ $sub->companyName }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-success" title="Verify Payment">
                                                <i class="icon-checkmark3"></i> Verify
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.b2b.reject', $sub->id) }}" style="display: inline;" onsubmit="return confirm('Cancel this subscription?')">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-danger" title="Cancel">
                                                <i class="icon-x"></i> Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">No subscriptions found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $subscriptions->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection