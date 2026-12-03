@extends('layouts.app')

@section('title', 'Edit Event Dates')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Edit Event Dates</h4>
        <div class="heading-elements">
            <a href="{{ route('sac.events.index') }}" class="btn btn-sm btn-default">
                <i class="icon-arrow-left13"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="content">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">{{ $event->event_name }}</h5>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('sac.events.update', $event->event_id) }}">
                @csrf

                <div class="form-group">
                    <label>Event Name <span class="text-danger">*</span></label>
                    <input type="text" name="event_name" class="form-control" value="{{ old('event_name', $event->event_name) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_start_date" class="form-control" value="{{ old('event_start_date', $event->event_start_date) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>End Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_end_date" class="form-control" value="{{ old('event_end_date', $event->event_end_date) }}" required>
                            <small class="text-muted">
                                <i class="icon-info22"></i> Certificates will be visible 1 day before this date.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status <span class="text-danger">*</span></label>
                    <select name="event_status" class="form-control" required>
                        <option value="1" {{ old('event_status', $event->event_status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('event_status', $event->event_status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="alert alert-warning">
                    <i class="icon-warning22"></i>
                    <strong>Note:</strong> Ukibadilisha end date, certificates visibility itabadilika automatically.
                    <br>
                    {{ __('sac.example_end_date') }} <strong>10 Nov 2026</strong>, {{ __('sac.certificates_show_from') }} <strong>9 Nov 2026</strong>.
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Save Dates</button>
                    <a href="{{ route('sac.events.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection