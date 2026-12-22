@extends('layouts.app')

@section('title', 'Penalty Details')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Penalty Details</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Penalty: {{ $penalty->payment_reference }}</h5>
                </div>
                <div class="panel-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">Reference</th>
                            <td><strong>{{ $penalty->payment_reference }}</strong></td>
                        </tr>
                        <tr>
                            <th>Company</th>
                            <td>{{ $penalty->company->companyName ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Event</th>
                            <td>{{ $penalty->event->event_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>{{ $penalty->penalty_type_label }}</td>
                        </tr>
                        <tr>
                            <th>Amount</th>
                            <td><strong>{{ number_format($penalty->amount, 2) }} {{ $penalty->currency }}</strong></td>
                        </tr>
                        <tr>
                            <th>Status</th>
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
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $penalty->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Issued At</th>
                            <td>{{ $penalty->issued_at ? $penalty->issued_at->format('d M Y H:i') : '-' }}</td>
                        </tr>
                        @if($penalty->paid_at)
                        <tr>
                            <th>Paid At</th>
                            <td>{{ $penalty->paid_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endif
                        @if($penalty->waived_at)
                        <tr>
                            <th>Waived At</th>
                            <td>{{ $penalty->waived_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Waiver Reason</th>
                            <td>{{ $penalty->waiver_reason }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($penalty->status == 'PENDING')
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Actions</h5>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('penalties.mark-paid', $penalty->penalty_id) }}" style="margin-bottom: 10px;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block"><i class="icon-checkmark3"></i> Mark as Paid</button>
                    </form>

                    <button type="button" class="btn btn-warning btn-block" data-toggle="modal" data-target="#waiveModal">
                        <i class="icon-x"></i> Waive Penalty
                    </button>
                </div>
            </div>
            @endif

            <div class="panel panel-flat">
                <div class="panel-body">
                    <a href="{{ route('penalties.index') }}" class="btn btn-default btn-block"><i class="icon-arrow-left13"></i> Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Waive Modal -->
<div id="waiveModal" class="modal fade" aria-modal="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title">Waive Penalty</h5>
            </div>
            <form method="POST" action="{{ route('penalties.waive', $penalty->penalty_id) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Waiver Reason <span class="text-danger">*</span></label>
                        <textarea name="waiver_reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-secondary">Close</button>
                    <button type="submit" class="btn btn-warning">Yes, Waive</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection