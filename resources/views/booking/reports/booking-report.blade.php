<x-app-layout>
    <title>{{ env('APP_NAME') }} | {{ $title }}</title>

    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="icon-home position-left"></i> Home</a></li>
                <li class="active">{{ $title }}</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>

    <div class="content">
        <div class="panel panel-white">
            <div class="panel-heading">
                <h6 class="panel-title text-bold">{{ $title }}</h6>
            </div>
            <div class="panel-body">
                <form method="GET" action="{{ route($route) }}" class="row">
                    <div class="form-group col-md-5">
                        <label>Event</label>
                        <select name="event" class="form-control">
                            <option value="all" {{ $event === 'all' ? 'selected' : '' }}>All events</option>
                            @foreach ($events as $item)
                                <option value="{{ $item->event_id }}" {{ $event === $item->event_id ? 'selected' : '' }}>{{ $item->event_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>From</label>
                        <input type="date" name="from" value="{{ $from }}" class="form-control">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To</label>
                        <input type="date" name="to" value="{{ $to }}" class="form-control">
                    </div>
                    <div class="form-group col-md-3" style="padding-top:26px">
                        <button type="submit" class="btn btn-primary">Show</button>
                        <button type="submit" name="export" value="1" class="btn btn-default">Download Excel</button>
                    </div>
                </form>

                <p class="text-muted">{{ number_format($rows->count()) }} {{ \Illuminate\Support\Str::plural('record', $rows->count()) }}</p>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                @foreach ($headings as $heading)
                                    <th>{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr>
                                    @foreach ($row as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($headings) }}" class="text-center text-muted">Nothing found for these filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
