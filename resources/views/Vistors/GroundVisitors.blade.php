<x-app-layout>
    <title>{{ env('APP_NAME') }} | Visitor Counter</title>
    @include('reports.partials.report-summary-styles')
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home2 position-left"></i>Home</a></li>
                <li class="active">View Visitor Counter Report</li>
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
                        <b>Visitor Counter Report</b> shows SabaSaba fair ground visitors and exhibitor counts for the selected date.
                    </p>
                </div>
                <div class=" row col-md-12 p-20 form-group" style="border:1px solid rgb(219, 219, 223);">
                    <form action="{{ route('ground_visitors.index') }}" method="POST">
                        @csrf
                        @method('GET')
                        <div class=" row col-md-12">
                            <div class=" col-md-8 form-group">
                                <label>Date</label>
                                <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class=" form-control">
                            </div>
                            <div class=" col-md-4 form-group text-right">
                                <button class=" btn btn-info mt-20 btn-ladda btn-ladda-spinner">Load Data <i class=" icon-reload-alt"></i></button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-md-12">
                    <div class="sams-report-summary">
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($adult) }}</p>
                            <p class="label">Adult</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($child) }}</p>
                            <p class="label">Child</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($cars) }}</p>
                            <p class="label">Car</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($badges) }}</p>
                            <p class="label">Badges</p>
                        </div>
                        <div class="sams-report-summary-card">
                            <p class="value">{{ number_format($adult + $child + $badges) }}</p>
                            <p class="label">Total Visitors</p>
                        </div>
                    </div>
                </div>

                <div class=" text-right text-muted">Requested on: {{ date('M d, Y h:i:s') }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
