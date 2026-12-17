@extends('layouts.app')

@section('title', 'Event Date Management')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Event Date Management</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    <div class="alert alert-info">
        <i class="icon-info22"></i>
        <strong>{{ __('sac.events_important_title') }}</strong> {{ __('sac.events_important_desc') }} 
        {{ __('sac.events_appear_notice') }}
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-calendar3"></i> All Events</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Event Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Certificates Visible?</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $index => $event)
                        @php
                            $endDate = \Carbon\Carbon::parse($event->event_end_date);
                            $visibleDate = $endDate->copy()->subDay();
                            $isVisible = \Carbon\Carbon::now()->gte($visibleDate);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $event->event_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->event_start_date)->format('d M Y') }}</td>
                            <td><strong>{{ $endDate->format('d M Y') }}</strong></td>
                            <td>
                                @if($event->event_status == 1)
                                    <span class="label label-success">Active</span>
                                @else
                                    <span class="label label-default">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($isVisible)
                                    <span class="label label-success">
                                        <i class="icon-checkmark3"></i> YES
                                    </span>
                                    <br><small class="text-muted">From {{ $visibleDate->format('d M Y') }}</small>
                                @else
                                    <span class="label label-warning">
                                        <i class="icon-clock2"></i> NO
                                    </span>
                                    <br><small class="text-muted">Will be visible from {{ $visibleDate->format('d M Y') }}</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sac.events.edit', $event->event_id) }}" class="btn btn-sm btn-primary">
                                    <i class="icon-pencil"></i> Edit Dates
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No events found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection