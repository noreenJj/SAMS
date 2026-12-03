@extends('layouts.app')

@section('title', 'Penalties Report')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Penalties Report</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalAmount, 2) }}</h2>
                    <p class="no-margin text-white">Total Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($paidAmount, 2) }}</h2>
                    <p class="no-margin text-white">Paid Amount</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($pendingAmount, 2) }}</h2>
                    <p class="no-margin text-white">Pending Amount</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Penalties Report</h5>
            <div class="heading-elements">
                <button onclick="window.print()" class="btn btn-sm btn-default"><i class="icon-printer"></i> Print</button>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('penalties.report') }}" class="form-inline" style="margin-bottom: 15px;">
                <select name="event_id" class="form-control input-sm">
                    <option value="">All Events</option>
                    @foreach($events as $event)
                        <option value="{{ $event->event_id }}" {{ request('event_id') == $event->event_id ? 'selected' : '' }}>{{ $event->event_name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from_date" class="form-control input-sm" value="{{ request('from_date') }}" placeholder="From">
                <input type="date" name="to_date" class="form-control input-sm" value="{{ request('to_date') }}" placeholder="To">
                <select name="status" class="form-control input-sm">
                    <option value="">All Status</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>Paid</option>
                    <option value="WAIVED" {{ request('status') == 'WAIVED' ? 'selected' : '' }}>Waived</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary"><i class="icon-search4"></i> Generate</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr class="bg-grey-200">
                            <th>#</th>
                            <th>Reference</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Issued</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penalties as $index => $penalty)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $penalty->payment_reference }}</td>
                                <td>{{ $penalty->company->companyName ?? '-' }}</td>
                                <td>{{ $penalty->penalty_type_label }}</td>
                                <td>{{ number_format($penalty->amount, 2) }} {{ $penalty->currency }}</td>
                                <td>{{ $penalty->status_label }}</td>
                                <td>{{ $penalty->issued_at ? $penalty->issued_at->format('d M Y') : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No penalties found</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-grey-200">
                            <th colspan="4">TOTAL</th>
                            <th colspan="3">{{ number_format($totalAmount, 2) }} TZS</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection