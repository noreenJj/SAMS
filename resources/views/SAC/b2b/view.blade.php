@extends('layouts.app')

@section('title', 'View B2B Profile')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — B2B Profile</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">{{ $company->companyName }}</h5>
                    <div class="heading-elements">
                        <a href="{{ route('b2b.edit', $company->companyID) }}" class="btn btn-sm btn-primary">
                            <i class="icon-pencil"></i> Edit
                        </a>
                        <a href="{{ route('b2b.index') }}" class="btn btn-sm btn-default">
                            <i class="icon-arrow-left13"></i> Back
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <h6 class="text-semibold">Company Profile</h6>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">Company Name</th>
                            <td>{{ $company->companyName }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $company->companyEmail ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Country</th>
                            <td>{{ $company->country ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Region</th>
                            <td>{{ $company->region ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Council</th>
                            <td>{{ $company->council ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Institution Type</th>
                            <td>
                                @if($company->institution_type == 'PUBLIC')
                                    <span class="label label-info">Public</span>
                                @elseif($company->institution_type == 'PRIVATE')
                                    <span class="label label-success">Private</span>
                                @elseif($company->institution_type == 'JOINT_VENTURE')
                                    <span class="label label-warning">Joint Venture</span>
                                @else
                                    <span class="label label-default">Not Set</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Originality</th>
                            <td>
                                @if($company->originality == 'DOMESTIC')
                                    <span class="label label-success">Domestic</span>
                                @elseif($company->originality == 'FOREIGN')
                                    <span class="label label-info">Foreign</span>
                                @elseif($company->originality == 'JOINT_VENTURE')
                                    <span class="label label-warning">Joint Venture</span>
                                @else
                                    <span class="label label-default">Not Set</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <h6 class="text-semibold" style="margin-top: 20px;">B2B Sectors ({{ $selectedSectors->count() }})</h6>
                    @if($selectedSectors->count() > 0)
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Sector Name</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($selectedSectors as $index => $sector)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $sector->sectorName }}</td>
                                        <td>
                                            @if($sector->is_primary)
                                                <span class="label label-warning"><i class="icon-star-full2"></i> Primary</span>
                                            @else
                                                <span class="label label-default">Secondary</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning">
                            <i class="icon-warning22"></i> No B2B sectors selected yet.
                            <a href="{{ route('b2b.edit', $company->companyID) }}">Add sectors</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">Quick Info</h5>
                </div>
                <div class="panel-body">
                    <div class="text-center">
                        <div class="icon-object border-warning-400 text-warning-400">
                            <i class="icon-briefcase"></i>
                        </div>
                        <h5 class="text-semibold">{{ $selectedSectors->count() }} Sectors</h5>
                        <p class="text-muted">B2B matching sectors</p>

                        @if($selectedSectors->where('is_primary', true)->count() > 0)
                            <p class="text-success">
                                <i class="icon-star-full2"></i>
                                Primary: <strong>{{ $selectedSectors->where('is_primary', true)->first()->sectorName }}</strong>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection