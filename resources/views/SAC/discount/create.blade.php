@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>New Discount Request</h4>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('discount.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Company <span class="text-danger">*</span></label>
                            <select name="companyID" class="form-control" required>
                                <option value="">-- Select Company --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->companyID }}" {{ old('companyID') == $company->companyID ? 'selected' : '' }}>
                                        {{ $company->companyName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Exhibition Year <span class="text-danger">*</span></label>
                            <select name="exhibition_year" class="form-control" required>
                                <option value="">-- Select Year --</option>
                                @foreach($years as $year)
                                    <option value="{{ $year->event_id }}" {{ old('exhibition_year') == $year->event_id ? 'selected' : '' }}>
                                        {{ $year->event_name ?? $year->event_id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Discount Type <span class="text-danger">*</span></label>
                            <input type="text" name="discount_type" class="form-control" value="{{ old('discount_type') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Requested Amount (TZS) <span class="text-danger">*</span></label>
                            <input type="number" name="requested_amount" class="form-control" value="{{ old('requested_amount') }}" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label>Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="4" required>{{ old('reason') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Supporting Documents (PDF, JPG, PNG)</label>
                            <input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Max 5MB per file</small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit Request</button>
                            <a href="{{ route('discount.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection