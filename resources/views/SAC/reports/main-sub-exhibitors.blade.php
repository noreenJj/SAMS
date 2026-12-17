
@extends('layouts.app')

@section('title', 'Main & Sub-Exhibitors Report')

@section('content')

<div class="page-header">
    <div class="page-header-content">
        <h4>
            <i class="icon-arrow-left52 position-left"></i>
            <span class="text-semibold">SAC Reports</span> —
            Main & Sub-Exhibitors
        </h4>

        <ul class="breadcrumb breadcrumb-caret position-right">
            <li><a href="/home">Home</a></li>
            <li><a href="#">SAC Reports</a></li>
            <li class="active">Main & Sub-Exhibitors</li>
        </ul>
    </div>
</div>

<div class="content">

    {{-- EVENT FILTER --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">
                <i class="icon-calendar position-left"></i>
                Filter Report by Exhibition Event
            </h5>
        </div>

        <div class="panel-body">

            <form method="GET"
                  action="{{ route('reports.main-sub-exhibitors') }}">

                <div class="row">

                    <div class="col-md-6">
                        <label for="event_id">
                            Select Event <span class="text-danger">*</span>
                        </label>

                        <select name="event_id"
                                id="event_id"
                                class="form-control"
                                required>

                            <option value="">-- Select Exhibition Event --</option>

                            @foreach($events as $event)
                                <option value="{{ $event->event_id }}"
                                    {{ $eventId == $event->event_id ? 'selected' : '' }}>
                                    {{ $event->event_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3" style="margin-top:25px;">

                        <button type="submit" class="btn btn-primary">
                            <i class="icon-filter4 position-left"></i>
                            Filter Report
                        </button>

                        <a href="{{ route('reports.main-sub-exhibitors') }}"
                           class="btn btn-default">
                            <i class="icon-reset position-left"></i>
                            Reset
                        </a>

                    </div>

                </div>

            </form>

            @if($selectedEvent)
                <br>
                <div class="alert alert-info">
                    <strong>Selected Event:</strong>
                    {{ $selectedEvent->event_name }}
                </div>
            @endif

        </div>
    </div>


    @if($eventId)

        {{-- SUMMARY CARDS --}}
        <div class="row">

            {{-- MAIN EXHIBITORS --}}
            <div class="col-md-6">
                <div class="panel panel-flat bg-primary-400">
                    <div class="panel-body text-center">

                        <h1 class="no-margin text-white">
                            {{ number_format($mainExhibitors) }}
                        </h1>

                        <p class="no-margin text-white">
                            Main Exhibitors
                        </p>

                        <br>

                        <a href="{{ route('reports.sac.reports.export-main', ['event_id' => $eventId]) }}"
                           class="btn btn-default btn-sm">

                            <i class="icon-file-excel"></i>
                            Export Main Exhibitors to Excel

                        </a>

                    </div>
                </div>
            </div>


            {{-- SUB-EXHIBITORS --}}
            <div class="col-md-6">
                <div class="panel panel-flat bg-success-400">
                    <div class="panel-body text-center">

                        <h1 class="no-margin text-white">
                            {{ number_format($subExhibitors) }}
                        </h1>

                        <p class="no-margin text-white">
                            Sub-Exhibitors
                        </p>

                        <br>

                        <a href="{{ route('reports.sac.reports.export-sub', ['event_id' => $eventId]) }}"
                           class="btn btn-default btn-sm">

                            <i class="icon-file-excel"></i>
                            Export Sub-Exhibitors to Excel

                        </a>

                    </div>
                </div>
            </div>

        </div>


        {{-- MAIN EXHIBITORS TABLE --}}
        <div class="panel panel-flat">

            <div class="panel-heading">
                <h5 class="panel-title">
                    Main Exhibitors —
                    {{ $selectedEvent->event_name }}
                </h5>
            </div>

            <div class="table-responsive">

                <table class="table table-striped table-hover datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Location</th>
                            <th>Region</th>
                            <th>Country</th>
                            <th>Originality</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($mainList as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->companyName }}</td>
                                <td>{{ $item->companyPhone ?? '-' }}</td>
                                <td>{{ $item->companyEmail ?? '-' }}</td>
                                <td>{{ $item->companyLocation ?? '-' }}</td>
                                <td>{{ $item->region ?? '-' }}</td>
                                <td>{{ $item->country ?? '-' }}</td>
                                <td>{{ $item->originality ?? '-' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No main exhibitors found for this event.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- SUB-EXHIBITORS TABLE --}}
        <div class="panel panel-flat">

            <div class="panel-heading">
                <h5 class="panel-title">
                    Sub-Exhibitors —
                    {{ $selectedEvent->event_name }}
                </h5>
            </div>

            <div class="table-responsive">

                <table class="table table-striped table-hover datatable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sub-Exhibitor Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Location</th>
                            <th>Main Company (Parent)</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($subList as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->company_name }}</td>
                                <td>{{ $item->company_phone ?? '-' }}</td>
                                <td>{{ $item->company_email ?? '-' }}</td>
                                <td>{{ $item->asscompany_location ?? '-' }}</td>
                                <td>{{ $item->main_company_name ?? 'N/A' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No sub-exhibitors found for this event.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    @else

        <div class="alert alert-info">
            <i class="icon-info22 position-left"></i>
            Please select an exhibition event above to view
            Main and Sub-Exhibitors.
        </div>

    @endif

</div>

@endsection


@push('scripts')

<script>
$(document).ready(function() {

    $('.datatable').DataTable({
        pageLength: 25,
        responsive: true,
        ordering: true,
        searching: true,
        autoWidth: false
    });

});
</script>

@endpush
