<x-app-layout>
    <title>{{ env('APP_NAME') }} | Main and Sub-Exhibitors</title>
    @include('reports.partials.report-summary-styles')
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">View Main and Sub-Exhibitors Report</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class=" content">
        <div class="panel panel-white">
            <div class=" panel-body">
                <div class=" col-md-12">
                    <p class=" alert alert-info">
                        <i class=" icon-info22"></i>
                        <b>Main and Sub-Exhibitors Report</b> lists main exhibitors and their sub-exhibitors for the selected exhibition event.
                    </p>
                </div>

                <div class=" row col-md-12 p-20 form-group" style="border:1px solid rgb(219, 219, 223);">
                    <form method="GET" action="{{ route('reports.main-sub-exhibitors') }}">
                        <div class=" row col-md-12">
                            <div class=" col-md-8 form-group">
                                <label>Event Name<i class=" text-danger">*</i></label>
                                <select name="event_id" id="event_id" class="form-control" required>
                                    <option value=""> - - - Select Event - - - </option>
                                    @foreach($events as $event)
                                        <option value="{{ $event->event_id }}" {{ $eventId == $event->event_id ? 'selected' : '' }}>
                                            {{ $event->event_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class=" col-md-4 form-group text-right">
                                <button type="submit" class=" btn btn-info mt-20 btn-ladda btn-ladda-spinner">Load Data <i class=" icon-reload-alt"></i></button>
                            </div>
                        </div>
                    </form>
                </div>

                @if($eventId)
                    <div class="col-md-12">
                        <div class="sams-report-summary">
                            <div class="sams-report-summary-card">
                                <p class="value">{{ number_format($mainExhibitors) }}</p>
                                <p class="label">Main Exhibitors</p>
                                <div class="actions">
                                    <a href="{{ route('reports.sac.reports.export-main', ['event_id' => $eventId]) }}" class="btn btn-default text-primary">Export Excel <i class="icon-download7"></i></a>
                                </div>
                            </div>
                            <div class="sams-report-summary-card">
                                <p class="value">{{ number_format($subExhibitors) }}</p>
                                <p class="label">Sub-Exhibitors</p>
                                <div class="actions">
                                    <a href="{{ route('reports.sac.reports.export-sub', ['event_id' => $eventId]) }}" class="btn btn-default text-primary">Export Excel <i class="icon-download7"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-bold">Main Exhibitors — {{ $selectedEvent->event_name }}</h6>
                            <table class="table table-bordered table-responsive table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-bold text-center">#</th>
                                        <th class="text-bold text-center">Company Name</th>
                                        <th class="text-bold text-center">Phone</th>
                                        <th class="text-bold text-center">Email</th>
                                        <th class="text-bold text-center">Location</th>
                                        <th class="text-bold text-center">Region</th>
                                        <th class="text-bold text-center">Country</th>
                                        <th class="text-bold text-center">Originality</th>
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
                                            <td colspan="8" class="text-center text-muted">No main exhibitors found for this event.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-bold">Sub-Exhibitors — {{ $selectedEvent->event_name }}</h6>
                            <table class="table table-bordered table-responsive table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-bold text-center">#</th>
                                        <th class="text-bold text-center">Sub-Exhibitor Name</th>
                                        <th class="text-bold text-center">Phone</th>
                                        <th class="text-bold text-center">Email</th>
                                        <th class="text-bold text-center">Location</th>
                                        <th class="text-bold text-center">Main Company (Parent)</th>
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
                                            <td colspan="6" class="text-center text-muted">No sub-exhibitors found for this event.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class=" text-right text-muted">Requested on: {{ date('M d, Y h:i:s') }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
