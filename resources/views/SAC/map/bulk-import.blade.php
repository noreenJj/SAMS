@extends('layouts.app')

@section('title', 'Bulk Import Booth Coordinates')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Bulk Import Coordinates</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger">{{ session('fail') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($totalBooths) }}</h1>
                    <p class="no-margin text-white">Total Booths</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h1 class="no-margin text-white">{{ number_format($boothsWithCoords) }}</h1>
                    <p class="no-margin text-white">Booths with Coordinates</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Upload CSV File</h5>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('map.import.post') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>CSV File <span class="text-danger">*</span></label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
                    <small class="text-muted">Max 5MB. Format: <code>boothNo,latitude,longitude,location</code></small>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-upload"></i> Upload & Import</button>
                </div>
            </form>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">CSV Format Example</h5>
        </div>
        <div class="panel-body">
            <pre>
boothNo,latitude,longitude,location
KRM-027,-6.86455750,39.27830870,Indoor
C.25A,-6.86328640,39.27908590,Outdoor
AHM-003,-6.86350000,39.27850000,Indoor
            </pre>
            <p class="text-muted">Header row inahitajika. Kila mstari una boothNo, latitude, longitude, na location (optional).</p>
        </div>
    </div>
</div>
@endsection