@extends('layouts.app')

@section('title', 'Company Categories')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Company Categories (Local / International)</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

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
                    <h2 class="no-margin text-white">{{ number_format($domesticCount) }}</h2>
                    <p class="no-margin text-white">Domestic</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($foreignCount) }}</h2>
                    <p class="no-margin text-white">Foreign</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($nullCount) }}</h2>
                    <p class="no-margin text-white">Not Set</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Companies List</h5>
            <div class="heading-elements">
                <form method="GET" action="{{ route('company-categories.index') }}" class="form-inline">
                    <input type="text" name="search" class="form-control input-sm" placeholder="Search company..." value="{{ request('search') }}">
                    <select name="originality" class="form-control input-sm">
                        <option value="">All Categories</option>
                        <option value="DOMESTIC" {{ request('originality') == 'DOMESTIC' ? 'selected' : '' }}>Domestic</option>
                        <option value="FOREIGN" {{ request('originality') == 'FOREIGN' ? 'selected' : '' }}>Foreign</option>
                        <option value="JOINT_VENTURE" {{ request('originality') == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint Venture</option>
                        <option value="NULL" {{ request('originality') == 'NULL' ? 'selected' : '' }}>Not Set</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="icon-search4"></i></button>
                    <a href="{{ route('company-categories.index') }}" class="btn btn-sm btn-default">Reset</a>
                </form>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('company-categories.bulk-update') }}" id="bulkForm">
                @csrf
                <div class="form-inline" style="margin-bottom: 15px;">
                    <label>{{ __('sac.change_selected_to') }}:</label>
                    <select name="originality" class="form-control input-sm">
                        <option value="DOMESTIC">Domestic</option>
                        <option value="FOREIGN">Foreign</option>
                        <option value="JOINT_VENTURE">Joint Venture</option>
                        <option value="">Not Set</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="icon-checkmark3"></i> Bulk Update</button>
                    <button type="button" class="btn btn-sm btn-default" onclick="selectAll()">Select All</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;"><input type="checkbox" id="checkAll" onclick="toggleAll(this)"></th>
                                <th>#</th>
                                <th>Company Name</th>
                                <th>Region</th>
                                <th>Current Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($companies as $index => $company)
                                <tr>
                                    <td><input type="checkbox" name="company_ids[]" value="{{ $company->companyID }}" class="company-checkbox"></td>
                                    <td>{{ ($companies->currentPage() - 1) * $companies->perPage() + $index + 1 }}</td>
                                    <td>{{ $company->companyName }}</td>
                                    <td>{{ $company->region ?? '-' }}</td>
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
                                    <td>
                                        @if($company->status == 1)
                                            <span class="label label-success">Active</span>
                                        @else
                                            <span class="label label-default">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('company-categories.update', $company->companyID) }}" style="display: inline;">
                                            @csrf
                                            <select name="originality" class="form-control input-xs" onchange="this.form.submit()" style="width: 130px; display: inline-block;">
                                                <option value="" {{ !$company->originality ? 'selected' : '' }}>Not Set</option>
                                                <option value="DOMESTIC" {{ $company->originality == 'DOMESTIC' ? 'selected' : '' }}>Domestic</option>
                                                <option value="FOREIGN" {{ $company->originality == 'FOREIGN' ? 'selected' : '' }}>Foreign</option>
                                                <option value="JOINT_VENTURE" {{ $company->originality == 'JOINT_VENTURE' ? 'selected' : '' }}>Joint Venture</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">No companies found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="text-center">
                {{ $companies->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<script>
function toggleAll(checkbox) {
    var checkboxes = document.querySelectorAll('.company-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = checkbox.checked;
    }
}

function selectAll() {
    var checkboxes = document.querySelectorAll('.company-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = true;
    }
}
</script>
@endsection