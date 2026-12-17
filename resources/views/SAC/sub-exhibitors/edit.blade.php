@extends('layouts.app')

@section('title', 'Edit Sub-Exhibitor')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Sub-Exhibitors</span> — Edit</h4>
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
            <h5 class="panel-title">Edit Sub-Exhibitor: {{ $subExhibitor->company_name }}</h5>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('sub-exhibitors.update', $subExhibitor->ass_company_id) }}">
                @csrf

                @if(auth()->user()->account_type == 1)
                    <div class="form-group">
                        <label>Main Company <span class="text-danger">*</span></label>
                        <select name="company_id" class="form-control" required>
                            <option value="">-- Select Company --</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->companyID }}" {{ $subExhibitor->company_id == $comp->companyID ? 'selected' : '' }}>
                                    {{ $comp->companyName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <label>Sub-Exhibitor Name <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $subExhibitor->company_name) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone <span class="text-danger">*</span></label>
                            <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone', $subExhibitor->company_phone) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="company_email" class="form-control" value="{{ old('company_email', $subExhibitor->company_email) }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Update</button>
                    <a href="{{ route('sub-exhibitors.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection