@extends('layouts.app')

@section('title', 'Sub-Exhibitors')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Sub-Exhibitors</h4>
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
        <div class="col-md-4">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalSubExhibitors) }}</h2>
                    <p class="no-margin text-white">Total Sub-Exhibitors</p>
                </div>
            </div>
        </div>
        @if($mySubExhibitors !== null)
        <div class="col-md-4">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($mySubExhibitors) }}</h2>
                    <p class="no-margin text-white">Your Sub-Exhibitors</p>
                </div>
            </div>
        </div>
        @endif
        <div class="col-md-4">
            <div class="panel panel-flat">
                <div class="panel-body text-center">
                    <a href="{{ route('sub-exhibitors.create') }}" class="btn btn-primary btn-lg btn-block">
                        <i class="icon-plus2"></i> Add Sub-Exhibitor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-users"></i> Sub-Exhibitors List</h5>
            <div class="heading-elements">
                <form method="GET" action="{{ route('sub-exhibitors.index') }}" class="form-inline">
                    <input type="text" name="search" class="form-control input-sm" placeholder="Search name, phone, email..." value="{{ request('search') }}">
                    @if(auth()->user()->account_type == 1)
                        <select name="company_id" class="form-control input-sm">
                            <option value="">All Companies</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->companyID }}" {{ request('company_id') == $comp->companyID ? 'selected' : '' }}>
                                    {{ $comp->companyName }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    <button type="submit" class="btn btn-sm btn-primary"><i class="icon-search4"></i></button>
                    <a href="{{ route('sub-exhibitors.index') }}" class="btn btn-sm btn-default">Reset</a>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Sub-Exhibitor Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Main Company</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subExhibitors as $index => $sub)
                        <tr>
                            <td>{{ ($subExhibitors->currentPage() - 1) * $subExhibitors->perPage() + $index + 1 }}</td>
                            <td><strong>{{ $sub->company_name }}</strong></td>
                            <td>{{ $sub->company_phone }}</td>
                            <td>{{ $sub->company_email ?? '-' }}</td>
                            <td>
                                <span class="label label-info">{{ $sub->main_company_name }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($sub->company_registered_at)->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('sub-exhibitors.edit', $sub->ass_company_id) }}" class="btn btn-xs btn-primary">
                                    <i class="icon-pencil"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('sub-exhibitors.destroy', $sub->ass_company_id) }}" style="display: inline;" onsubmit="return confirm('Futa sub-exhibitor hii?')">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-danger">
                                        <i class="icon-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No sub-exhibitors found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="text-center">
            {{ $subExhibitors->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection