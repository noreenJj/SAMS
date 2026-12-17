@extends('layouts.app')

@section('title', 'Penalties Management')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Penalties Management</h4>
        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC</a></li>
            <li class="active">Penalties</li>
        </ul>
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
        <div class="col-md-3">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalPenalties) }}</h2>
                    <p class="no-margin text-white">Total Penalties</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($pendingPenalties) }}</h2>
                    <p class="no-margin text-white">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($paidPenalties) }}</h2>
                    <p class="no-margin text-white">Paid</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-danger-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalAmount, 2) }}</h2>
                    <p class="no-margin text-white">Pending Amount (TZS)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">All Penalties</h5>
            <div class="heading-elements">
                <a href="{{ route('penalties.report') }}" class="btn btn-sm btn-info"><i class="icon-file-text2"></i> Report</a>
                <a href="{{ route('penalties.create') }}" class="btn btn-sm btn-primary"><i class="icon-plus2"></i> Add Penalty</a>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('penalties.index') }}" class="form-inline" style="margin-bottom: 15px;">
                <select name="status" class="form-control input-sm">
                    <option value="">All Status</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>Paid</option>
                    <option value="WAIVED" {{ request('status') == 'WAIVED' ? 'selected' : '' }}>Waived</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <select name="penalty_type" class="form-control input-sm">
                    <option value="">All Types</option>
                    <option value="LATE_PAYMENT" {{ request('penalty_type') == 'LATE_PAYMENT' ? 'selected' : '' }}>Late Payment</option>
                    <option value="NO_SHOW" {{ request('penalty_type') == 'NO_SHOW' ? 'selected' : '' }}>No Show</option>
                    <option value="DAMAGE" {{ request('penalty_type') == 'DAMAGE' ? 'selected' : '' }}>Damage</option>
                    <option value="RULE_VIOLATION" {{ request('penalty_type') == 'RULE_VIOLATION' ? 'selected' : '' }}>Rule Violation</option>
                    <option value="OTHER" {{ request('penalty_type') == 'OTHER' ? 'selected' : '' }}>Other</option>
                </select>
                <select name="event_id" class="form-control input-sm">
                    <option value="">All Events</option>
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}" {{ request('event_id') == $event->event_id ? 'selected' : '' }}>{{ $event->event_name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('penalties.index') }}" class="btn btn-sm btn-default">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Reference</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Issued</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penalties as $index => $penalty)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $penalty->payment_reference }}</strong></td>
                                <td>{{ $penalty->company->companyName ?? '-' }}</td>
                                <td>{{ $penalty->penalty_type_label }}</td>
                                <td>{{ number_format($penalty->amount, 2) }} {{ $penalty->currency }}</td>
                                <td>
                                    @if($penalty->status == 'PENDING')
                                        <span class="label label-warning">Pending</span>
                                    @elseif($penalty->status == 'PAID')
                                        <span class="label label-success">Paid</span>
                                    @elseif($penalty->status == 'WAIVED')
                                        <span class="label label-info">Waived</span>
                                    @else
                                        <span class="label label-default">Cancelled</span>
                                    @endif
                                </td>
                                <td>{{ $penalty->issued_at ? $penalty->issued_at->format('d M Y') : '-' }}</td>
                                <td>
                                    <a href="{{ route('penalties.show', $penalty->penalty_id) }}" class="btn btn-xs btn-default"><i class="icon-eye"></i> View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">No penalties found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $penalties->links() }}
            </div>
        </div>
    </div>
</div>
@endsection