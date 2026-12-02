<x-app-layout>
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>PERMIT REVENUE REPORT</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('permitDashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Permit Revenue</li>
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
                            <i class="icon-stats-dots"></i>
                            Permit Revenue Summary
                        </h5>
                        <div class="card-tools">
                         <a href="{{ route('permit_reports.revenue.export') }}"
                            class="btn btn-success btn-sm">
                            <i class="icon-file-excel"></i>
                                 Export to Excel
                        </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Currency</th>
                                        <th>Number of Invoices</th>
                                        <th>Total Invoice Amount</th>
                                        <th>Total Amount Paid</th>
                                        <th>Outstanding Amount</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($data as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->currency ?? 'N/A' }}</td>
                                            <td class="text-right">
                                                {{ number_format((float) ($row->invoiceCount ?? 0)) }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format((float) ($row->totalInvoiceAmount ?? 0), 2) }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format((float) ($row->totalAmountPaid ?? 0), 2) }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format((float) ($row->outstanding ?? 0), 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <strong>No permit revenue records found.</strong>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <strong>Currency totals are shown separately.</strong>
                            Do not combine amounts from different currencies.
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-app-layout>