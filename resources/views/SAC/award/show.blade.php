@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>Award Details</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Company:</strong> {{ $award->company->companyName ?? 'N/A' }}<br>
                            <strong>Award:</strong> {{ $award->award_name }}<br>
                            <strong>Position:</strong> {{ $award->award_position ?? 'N/A' }}<br>
                            <strong>Year:</strong> {{ $award->exhibition_year }}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> {{ $award->created_at->format('d M Y') }}<br>
                        </div>
                    </div>

                    @if($award->award_description)
                        <div class="form-group">
                            <label><strong>Description:</strong></label>
                            <p>{{ $award->award_description }}</p>
                        </div>
                    @endif

                    <div class="form-group">
                        @if($award->certificate_path)
                            <a href="{{ asset($award->certificate_path) }}" target="_blank" class="btn btn-primary">
                                <i class="icon-download"></i> Download Certificate
                            </a>
                        @endif
                        @if($award->award_photo_path)
                            <a href="{{ asset($award->award_photo_path) }}" target="_blank" class="btn btn-info">
                                <i class="icon-image2"></i> View Award Photo
                            </a>
                        @endif
                    </div>

                    <hr>
                    <a href="{{ route('award.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection