@extends('layouts.app')

@section('title', 'B2B Management')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — B2B Management</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- Completion Rate Banner --}}
    <div class="panel panel-flat bg-info-300">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-8">
                    <h4 class="no-margin"><i class="icon-clipboard3"></i> B2B Profile Completion Rate</h4>
                    <p class="no-margin">
                        <strong>{{ $completeProfiles }}</strong> of <strong>{{ number_format($totalCompanies) }}</strong> companies have completed their B2B profile 
                        (<strong>{{ $completionRate }}%</strong>)
                    </p>
                    <p class="no-margin text-muted" style="margin-top: 5px;">
                        <i class="icon-info22"></i> Companies need to fill: Country, Council, Institution Type, and at least 1 Sector to be "Complete"
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="progress" style="height: 30px; margin-top: 10px;">
                        <div class="progress-bar progress-bar-success progress-bar-striped active" 
                             style="width: {{ $completionRate }}%; line-height: 30px;">
                            <strong>{{ $completionRate }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalCompanies) }}</h2>
                    <p class="no-margin text-white">Total Companies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($withCountry) }}</h2>
                    <p class="no-margin text-white">With Country</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($withCouncil) }}</h2>
                    <p class="no-margin text-white">With Council</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($withSectors) }}</h2>
                    <p class="no-margin text-white">With Sectors</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Companies B2B Profiles</h5>
            <div class="heading-elements">
                <form method="GET" action="{{ route('b2b.index') }}" class="form-inline">
                    <input type="text" name="search" class="form-control input-sm" placeholder="Search company..." value="{{ request('search') }}">
                    <input type="text" name="country" class="form-control input-sm" placeholder="Country..." value="{{ request('country') }}">
                    <select name="institution_type" class="form-control input-sm">
                        <option value="">All Types</option>
                        <option value="PUBLIC" {{ request('institution_type') == 'PUBLIC' ? 'selected' : '' }}>Public</option>
                        <option value="PRIVATE" {{ request('institution_type') == 'PRIVATE' ? 'selected' : '' }}>Private</option>
                        <option value="JOINT_VENTURE" {{ request('institution_type') == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint Venture</option>
                    </select>
                    <select name="profile_status" class="form-control input-sm">
                        <option value="">All Profiles</option>
                        <option value="complete" {{ request('profile_status') == 'complete' ? 'selected' : '' }}>Complete</option>
                        <option value="incomplete" {{ request('profile_status') == 'incomplete' ? 'selected' : '' }}>Incomplete</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="icon-search4"></i></button>
                    <a href="{{ route('b2b.index') }}" class="btn btn-sm btn-default">Reset</a>
                </form>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Country</th>
                            <th>Region</th>
                            <th>Council</th>
                            <th>Institution</th>
                            <th>Profile Status</th>
                            <th>Sectors</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $index => $company)
                            @php
                                $hasCountry = !empty($company->country);
                                $hasCouncil = !empty($company->council);
                                $hasInstitution = !empty($company->institution_type);
                                $hasSectors = isset($sectorsByCompany[$company->companyID]) && count($sectorsByCompany[$company->companyID]) > 0;
                                $isComplete = $hasCountry && $hasCouncil && $hasInstitution && $hasSectors;
                            @endphp
                            <tr>
                                <td>{{ ($companies->currentPage() - 1) * $companies->perPage() + $index + 1 }}</td>
                                <td>{{ $company->companyName }}</td>
                                <td>
                                    @if($hasCountry)
                                        {{ $company->country }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $company->region ?? '-' }}</td>
                                <td>
                                    @if($hasCouncil)
                                        {{ $company->council }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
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
                                <td>
                                    @if($isComplete)
                                        <span class="label label-success"><i class="icon-checkmark3"></i> Complete</span>
                                    @else
                                        <span class="label label-warning"><i class="icon-warning22"></i> Incomplete</span>
                                        <br>
                                        <small class="text-muted">
                                            @if(!$hasCountry) Country, @endif
                                            @if(!$hasCouncil) Council, @endif
                                            @if(!$hasSectors) Sectors @endif
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($hasSectors)
                                        @foreach($sectorsByCompany[$company->companyID] as $sector)
                                            @if($sector->is_primary)
                                                <span class="label label-warning" title="Primary"><i class="icon-star-full2"></i> {{ $sector->sectorName }}</span>
                                            @else
                                                <span class="label label-default">{{ $sector->sectorName }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('b2b.view', $company->companyID) }}" class="btn btn-xs btn-info">
                                        <i class="icon-eye"></i> View
                                    </a>
                                    <a href="{{ route('b2b.edit', $company->companyID) }}" class="btn btn-xs btn-primary">
                                        <i class="icon-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">No companies found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="text-center">
                {{ $companies->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection