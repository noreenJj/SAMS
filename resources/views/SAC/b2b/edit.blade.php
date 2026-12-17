@extends('layouts.app')

@section('title', 'Edit B2B Profile')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Edit B2B Profile</h4>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">{{ $company->companyName }}</h5>
        </div>
        <div class="panel-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('b2b.update', $company->companyID) }}">
                @csrf

                <h6 class="text-semibold">Company Profile</h6>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Country</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country', $company->country) }}" placeholder="e.g., Tanzania, Kenya, China">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Region</label>
                            <input type="text" class="form-control" value="{{ $company->region ?? '' }}" disabled>
                            <small class="text-muted">Region inabadilishwa kwenye company profile</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Council (Halmashauri)</label>
                            <input type="text" name="council" class="form-control" value="{{ old('council', $company->council) }}" placeholder="e.g., Kinondoni, Ilala">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Institution Type</label>
                            <select name="institution_type" class="form-control">
                                <option value="">-- Select --</option>
                                <option value="PUBLIC" {{ old('institution_type', $company->institution_type) == 'PUBLIC' ? 'selected' : '' }}>{{ __('sac.public_institution') }}</option>
                                <option value="PRIVATE" {{ old('institution_type', $company->institution_type) == 'PRIVATE' ? 'selected' : '' }}>{{ __('sac.private_institution') }}</option>
                                <option value="JOINT_VENTURE" {{ old('institution_type', $company->institution_type) == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint Venture</option>
                            </select>
                        </div>
                    </div>
                </div>

                <h6 class="text-semibold" style="margin-top: 20px;">{{ __('sac.b2b_sectors_title') }}</h6>
                <p class="text-muted">{{ __('sac.b2b_sectors_desc') }}</p>

                <div class="row">
                    @foreach($sectors as $sector)
                        <div class="col-md-6">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="sector_ids[]" value="{{ $sector->sectorID }}"
                                        {{ $selectedSectors->contains('sectorID', $sector->sectorID) ? 'checked' : '' }}>
                                    {{ $sector->sectorName }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Save B2B Profile</button>
                    <a href="{{ route('b2b.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection