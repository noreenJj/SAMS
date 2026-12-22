@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Expired Invoices Report
                        <a href="{{ route('expired-invoices.export', request()->query()) }}" class="btn btn-success float-right">
                            <i class="icon-download"></i> Export CSV
                        </a>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Total Expired</h5>
                                    <h3>{{ number_format($totalExpired) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>Total Amount</h5>
                                    <h3>{{ number_format($totalAmount, 2) }} TZS</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>Total Paid</h5>
                                    <h3>{{ number_format($totalPaid, 2) }} TZS</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5>Total Balance</h5>
                                    <h3>{{ number_format($totalBalance, 2) }} TZS</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <form method="GET" action="{{ route('expired-invoices.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label>Expiry Days</label>
                                <input type="number" name="expiry_days" class="form-control" value="{{ $expiryDays }}" min="1">
                            </div>
                            <div class="col-md-3">
                                <label>From Date</label>
                                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label>To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label>Company</label>
                                <select name="company" class="form-control">
                                    <option value="">All Companies</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->companyID }}" {{ request('company') == $company->companyID ? 'selected' : '' }}>
                                            {{ $company->companyName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-info btn-block">Filter</button>
                            </div>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Invoice ID</th>
                                    <th>Company</th>
                                    <th>Total Amount</th>
                                    <th>Amount Paid</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Created Date</th>
                                    <th>Days Overdue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($invoices as $invoice)
                                    <tr>
                                        <td>{{ $loop->iteration + ($invoices->currentPage() - 1) * $invoices->perPage() }}</td>
                                        <td>{{ $invoice->advice_note_id }}</td>
                                        <td>{{ $invoice->company->companyName ?? 'N/A' }}</td>
                                        <td>{{ number_format($invoice->total_amount, 2) }} TZS</td>
                                        <td>{{ number_format($invoice->amount_paid, 2) }} TZS</td>
                                        <td>{{ number_format($invoice->balance, 2) }} TZS</td>
                                        <td>
                                            <span class="badge badge-danger">{{ $invoice->payment_status }}</span>
                                        </td>
                                        <td>{{ $invoice->created_at ? $invoice->created_at->format('d M Y') : 'N/A' }}</td>
                                        <td>{{ $invoice->created_at ? \Carbon\Carbon::now()->diffInDays($invoice->created_at) : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No expired invoices found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection