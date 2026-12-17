@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Discount Request Details</h4>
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
                            <strong>Company:</strong> {{ $discountRequest->company->companyName ?? 'N/A' }}<br>
                            <strong>Year:</strong> {{ $discountRequest->exhibition_year }}<br>
                            <strong>Type:</strong> {{ $discountRequest->discount_type }}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            @if($discountRequest->status == 'PENDING')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($discountRequest->status == 'APPROVED')
                                <span class="badge badge-success">Approved</span>
                            @else
                                <span class="badge badge-danger">Rejected</span>
                            @endif
                            <br>
                            <strong>Date:</strong> {{ $discountRequest->created_at->format('d M Y H:i') }}<br>
                            <strong>Requested:</strong> {{ number_format($discountRequest->requested_amount, 2) }} TZS<br>
                            <strong>Approved:</strong> {{ number_format($discountRequest->approved_amount, 2) }} TZS
                        </div>
                    </div>

                    <div class="form-group">
                        <label><strong>Reason:</strong></label>
                        <p>{{ $discountRequest->reason }}</p>
                    </div>

                    @if($discountRequest->admin_comment)
                        <div class="form-group">
                            <label><strong>Admin Comment:</strong></label>
                            <p>{{ $discountRequest->admin_comment }}</p>
                        </div>
                    @endif

                    @if($discountRequest->documents && count($discountRequest->documents) > 0)
                        <div class="form-group">
                            <label><strong>Supporting Documents:</strong></label>
                            <ul>
                                @foreach($discountRequest->documents as $doc)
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

                    @if(auth()->user()->account_type == 1 && $discountRequest->status == 'PENDING')
                        <hr>
                        <h5>Admin Action</h5>
                        <form method="POST" action="{{ route('discount.approve', $discountRequest->discount_request_id) }}">
                            @csrf
                            <div class="form-group">
                                <label>Decision <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="">-- Select --</option>
                                    <option value="APPROVED">Approve</option>
                                    <option value="REJECTED">Reject</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Approved Amount (TZS)</label>
                                <input type="number" name="approved_amount" class="form-control" step="0.01" min="0">
                            </div>
                            <div class="form-group">
                                <label>Comment</label>
                                <textarea name="admin_comment" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Decision</button>
                        </form>
                    @endif

                    <hr>
                    <a href="{{ route('discount.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection