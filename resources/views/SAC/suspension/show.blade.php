@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Suspension Details</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Company:</strong> {{ $suspension->company->companyName ?? 'N/A' }}<br>
                            <strong>Year:</strong> {{ $suspension->exhibition_year }}<br>
                            <strong>Reason:</strong> {{ $suspension->reason }}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            @if($suspension->status == 'ACTIVE')
                                <span class="badge badge-danger">Active</span>
                            @elseif($suspension->status == 'PENDING_REVIEW')
                                <span class="badge badge-warning">Pending Review</span>
                            @elseif($suspension->status == 'CLEARED')
                                <span class="badge badge-success">Cleared</span>
                            @else
                                <span class="badge badge-secondary">Rejected</span>
                            @endif
                            <br>
                            <strong>Period:</strong>
                            @if($suspension->start_date)
                                {{ $suspension->start_date->format('d M Y') }}
                                @if($suspension->end_date)
                                    - {{ $suspension->end_date->format('d M Y') }}
                                @endif
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    @if($suspension->description)
                        <div class="form-group">
                            <label><strong>Description:</strong></label>
                            <p>{{ $suspension->description }}</p>
                        </div>
                    @endif

                    @if($suspension->documents && count($suspension->documents) > 0)
                        <div class="form-group">
                            <label><strong>Documents:</strong></label>
                            <ul>
                                @foreach($suspension->documents as $doc)
                                    <li>
                                        <a href="{{ asset('storage/' . $doc->document_path) }}" target="_blank">
                                            {{ $doc->document_name }}
                                        </a>
                                        ({{ number_format($doc->document_size / 1024, 2) }} KB)
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(auth()->user()->account_type == 1 && $suspension->status == 'PENDING_REVIEW')
                        <hr>
                        <h5>Admin Review</h5>
                        <form method="POST" action="{{ route('suspension.review', $suspension->suspension_id) }}">
                            @csrf
                            <div class="form-group">
                                <label>Decision <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="">-- Select --</option>
                                    <option value="CLEARED">Clear (Approve Appeal)</option>
                                    <option value="REJECTED">Reject Appeal</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Comment</label>
                                <textarea name="admin_comment" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Decision</button>
                        </form>
                    @endif

                    @if(auth()->user()->id == $suspension->userID && in_array($suspension->status, ['ACTIVE', 'REJECTED']))
                        <hr>
                        <h5>Submit Appeal</h5>
                        <form method="POST" action="{{ route('suspension.upload', $suspension->suspension_id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Supporting Documents (PDF, JPG, PNG) <span class="text-danger">*</span></label>
                                <input type="file" name="documents[]" class="form-control" multiple required accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="form-group">
                                <label>Notes</label>
                                <textarea name="notes" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Appeal</button>
                        </form>
                    @endif

                    <hr>
                    <a href="{{ route('suspension.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection