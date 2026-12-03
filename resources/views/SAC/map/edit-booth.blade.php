@extends('layouts.app')

@section('title', 'Edit Booth Coordinates')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Edit Booth Coordinates</h4>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Booth: {{ $booth->boothNo }}</h5>
        </div>
        <div class="panel-body">
            @if(session('fail'))
                <div class="alert alert-danger">{{ session('fail') }}</div>
            @endif

            <form method="POST" action="{{ route('map.update-booth', $booth->boothID) }}">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Latitude <span class="text-danger">*</span></label>
                            <input type="text" name="latitude" class="form-control" value="{{ $booth->latitude }}" placeholder="e.g., -6.86328640" required>
                            <small class="text-muted">Between -90 and 90</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Longitude <span class="text-danger">*</span></label>
                            <input type="text" name="longitude" class="form-control" value="{{ $booth->longitude }}" placeholder="e.g., 39.27908590" required>
                            <small class="text-muted">Between -180 and 180</small>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Location (Indoor/Outdoor)</label>
                    <select name="location" class="form-control">
                        <option value="">-- Select --</option>
                        <option value="Indoor" {{ $booth->location == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                        <option value="Outdoor" {{ $booth->location == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Save Coordinates</button>
                    <a href="{{ route('map.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection