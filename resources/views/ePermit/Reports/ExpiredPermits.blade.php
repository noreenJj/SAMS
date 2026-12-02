<x-app-layout>
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>EXPIRED PERMIT REPORT</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('permitDashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Expired Permits</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="icon-file-excel"></i>
                            Expired Permit Invoices
                        </h5>
                        <div class="card-tools">
                            <a href="{{ route('permit_reports.expired.export') }}"
                               class="btn btn-success btn-sm">
                                <i class="icon-file-excel"></i>
                                Export to Excel
                            </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice No</th>
                                        <th>Company Name</th>
                                        <th>Event Title</th>
                                        <th>Expiry Date</th>
                                        <th>New Expiry Date</th>
                                        <th>Invoice Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($data as $invoice)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $invoice->invoiceNo ?? 'N/A' }}</td>
                                            <td>{{ $invoice->companyName ?? 'N/A' }}</td>
                                            <td>{{ $invoice->eventTitle ?? 'N/A' }}</td>
                                            <td>{{ $invoice->expireDate ?? 'N/A' }}</td>
                                            <td>{{ $invoice->newExpireDate ?? 'N/A' }}</td>
                                            <td>
                                                @if((int) ($invoice->invoiceStatus ?? 0) === 2)
                                                    <span class="badge badge-danger">EXPIRED</span>
                                                @elseif((int) ($invoice->invoiceStatus ?? 0) === 1)
                                                    <span class="badge badge-warning">ACTIVE</span>
                                                @elseif((int) ($invoice->invoiceStatus ?? 0) === 0)
                                                    <span class="badge badge-secondary">CANCELED</span>
                                                @else
                                                    <span class="badge badge-secondary">UNKNOWN</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <strong>No expired permit invoices found.</strong>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <strong>Total Expired Permit Invoices:</strong>
                            {{ $data->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-app-layout>