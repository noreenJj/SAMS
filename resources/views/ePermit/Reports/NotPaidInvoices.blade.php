
<x-app-layout>
    <div class="content-wrapper">

        {{-- Page Header --}}
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>NOT PAID PERMIT INVOICES REPORT</h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('permitDashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Not Paid Invoices</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <section class="content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="icon-file-excel"></i>
                            Not Paid Permit Invoices
                        </h5>

                        <div class="card-tools">
                            <a href="{{ route('permit_invoice_reports.export', 'not-paid') }}"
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
                                        <th>Invoice No</th>
                                        <th>Company Name</th>
                                        <th>Event Title</th>
                                        <th>Control Number</th>
                                        <th>Invoice Amount</th>
                                        <th>Currency</th>
                                        <th>Amount Paid</th>
                                        <th>Invoice Status</th>
                                        <th>Reviewed By</th>
                                        <th>Invoice Date</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($data as $invoice)

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                {{ $invoice->invoiceNo ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $invoice->companyName ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $invoice->eventTitle ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $invoice->controlNumber ?? 'N/A' }}
                                            </td>

                                            <td class="text-right">
                                                {{ number_format((float) ($invoice->invoiceAmount ?? 0), 2) }}
                                            </td>

                                            <td>
                                                {{ $invoice->currency ?? 'N/A' }}
                                            </td>

                                            <td class="text-right">
                                                {{ number_format((float) ($invoice->amountPaid ?? 0), 2) }}
                                            </td>

                                            <td>
                                                @if((float) ($invoice->amountPaid ?? 0) > 0)
                                                    <span class="badge badge-warning">
                                                        PARTIALLY PAID
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">
                                                        NOT PAID
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $invoice->reviewedBy ?? 'N/A' }}
                                            </td>

                                            <td>
                                                @if(!empty($invoice->invoiceDate))
                                                    {{ \Carbon\Carbon::parse($invoice->invoiceDate)->format('d-m-Y') }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="11" class="text-center">
                                                <strong>No unpaid permit invoices found.</strong>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                                @if($data->count() > 0)
                                    <tfoot>
                                        <tr>
                                            <th colspan="5" class="text-right">
                                                TOTAL:
                                            </th>

                                            <th class="text-right">
                                                {{ number_format($data->sum('invoiceAmount'), 2) }}
                                            </th>

                                            <th></th>

                                            <th class="text-right">
                                                {{ number_format($data->sum('amountPaid'), 2) }}
                                            </th>

                                            <th colspan="3"></th>
                                        </tr>
                                    </tfoot>
                                @endif

                            </table>

                        </div>

                        <div class="mt-2">
                            <strong>Total Not Paid / Partially Paid Invoices:</strong>
                            {{ $data->count() }}
                        </div>

                    </div>
                </div>

            </div>
        </section>

    </div>
</x-app-layout>
