@extends('layouts.app')
@section('content')
<div class="container" style="padding: 20px;">
    <h2>My Invoices</h2>
    @if($totalOutstanding > 0)
        <div class="alert alert-warning">
            <strong>Outstanding Balance:</strong> {{ number_format($totalOutstanding, 2) }}
        </div>
    @endif
    <div class="panel panel-flat">
        <div class="panel-heading"><h5>Invoices ({{ count($invoices ?? []) }})</h5></div>
        <div class="panel-body">
            @if(count($invoices ?? []) > 0)
                <table class="table table-striped">
                    <thead><tr><th>Invoice #</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($invoices as $inv)
                            <tr>
                                <td>{{ $inv->invoice_number ?? $inv->advice_note_id ?? 'N/A' }}</td>
                                <td>{{ number_format($inv->total_amount ?? 0) }} {{ $inv->currency ?? 'TZS' }}</td>
                                <td>{{ number_format($inv->amount_paid ?? 0) }}</td>
                                <td>
                                    @if(in_array($inv->advice_note_status ?? '', ['PAID', 'COMPLETED']))
                                        <span class="label label-success">Paid</span>
                                    @else
                                        <span class="label label-warning">{{ $inv->advice_note_status ?? 'Pending' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No invoices yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection