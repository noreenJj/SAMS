
<x-app-layout>
    <div class="content-wrapper">
        <div class="content-header">
            <h4>NOT SUBMITTED APPLICATIONS REPORT</h4>
        </div>

        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h5>Not Submitted Applications</h5>

                    @if(session('permitData'))
                        <form action="{{ route('export_permit_reports') }}"
                              method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                Export to Excel
                            </button>
                        </form>
                    @endif
                </div>

                <div class="card-body">
                    @if($data->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Company Name</th>
                                        <th>Event Title</th>
                                        <th>Event Venue</th>
                                        <th>Control Number</th>
                                        <th>Invoice Amount</th>
                                        <th>Amount Paid</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->companyName }}</td>
                                            <td>
                                                {{ $item->eventTitle }}
                                                ({{ $item->promotionEventTypeName }})
                                            </td>
                                            <td>{{ $item->venueAddress }}</td>
                                            <td>{{ $item->controlNumber }}</td>
                                            <td>
                                                {{ number_format($item->invoiceAmount ?? 0, 2) }}
                                                {{ $item->currency }}
                                            </td>
                                            <td>
                                                {{ number_format($item->amountPaid ?? 0, 2) }}
                                                {{ $item->currency }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            No not submitted applications found.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
