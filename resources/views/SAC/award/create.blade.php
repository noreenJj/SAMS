@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>New Award</h4>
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

                    <form method="POST" action="{{ route('award.store') }}" enctype="multipart/form-data">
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
                            <input type="text" name="exhibition_year" class="form-control" value="{{ old('exhibition_year', date('Y')) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Award Name <span class="text-danger">*</span></label>
                            <input type="text" name="award_name" class="form-control" value="{{ old('award_name') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Position</label>
                            <input type="text" name="award_position" class="form-control" value="{{ old('award_position') }}" placeholder="e.g., 1st, 2nd, 3rd">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="award_description" class="form-control" rows="3">{{ old('award_description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Certificate Template (PDF, JPG, PNG)</label>
                            <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        
                    <small class="text-muted d-block mt-1">
                        <i class="icon-info22"></i>
                        This template will be used to generate certificates with the company name automatically filled in.
                    </small>
                </div>

                        <div class="form-group">
                            <label>Award Photo (JPG, PNG)</label>
                            <input type="file" name="award_photo" class="form-control" accept=".jpg,.jpeg,.png">
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Create Award</button>
                            <a href="{{ route('award.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection