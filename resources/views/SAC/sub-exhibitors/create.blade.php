@extends('layouts.app')

@section('title', 'Add Sub-Exhibitor')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Sub-Exhibitors</span> — Add New</h4>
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
            <h5 class="panel-title">Add Sub-Exhibitor</h5>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('sub-exhibitors.store') }}">
                @csrf

                @if(auth()->user()->account_type == 1)
                    <div class="form-group">
                        <label>Main Company <span class="text-danger">*</span></label>
                        <select name="company_id" class="form-control" required>
                            <option value="">-- Select Company --</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->companyID }}" {{ old('company_id') == $comp->companyID ? 'selected' : '' }}>
                                    {{ $comp->companyName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="icon-info22"></i> You are adding a sub-exhibitor under: <strong>{{ $company->companyName ?? 'Your Company' }}</strong>
                    </div>
                @endif

                <div class="form-group">
                    <label>Sub-Exhibitor Name <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="e.g., ABC Trading Co." required>
                </div>
                <div class="form-group">
                    <label>Location <span class="text-danger">*</span></label>
                    <input type="text" name="asscompany_location" class="form-control" value="{{ old('asscompany_location') }}" placeholder="e.g., Dar es Salaam" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone <span class="text-danger">*</span></label>
                            <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone') }}" placeholder="e.g., +255 712 345 678" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="company_email" class="form-control" value="{{ old('company_email') }}" placeholder="e.g., info@company.co.tz">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Save Sub-Exhibitor</button>
                    <a href="{{ route('sub-exhibitors.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection