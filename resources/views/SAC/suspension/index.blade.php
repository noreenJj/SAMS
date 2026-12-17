@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Suspension Records
                        @if(auth()->user()->account_type == 1)
                            <a href="{{ route('suspension.create') }}" class="btn btn-primary float-right">
                                <i class="icon-plus2"></i> New Suspension
                            </a>
                        @endif
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <form method="GET" action="{{ route('suspension.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="ACTIVE" {{ request('status') == 'ACTIVE' ? 'selected' : '' }}>Active</option>
                                    <option value="PENDING_REVIEW" {{ request('status') == 'PENDING_REVIEW' ? 'selected' : '' }}>Pending Review</option>
                                    <option value="CLEARED" {{ request('status') == 'CLEARED' ? 'selected' : '' }}>Cleared</option>
                                    <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-info">Filter</button>
                                <a href="{{ route('suspension.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Company</th>
                                    <th>Year</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Period</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($suspensions as $suspension)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $suspension->company->companyName ?? 'N/A' }}</td>
                                        <td>{{ $suspension->exhibition_year }}</td>
                                        <td>{{ $suspension->reason }}</td>
                                        <td>
                                            @if($suspension->status == 'ACTIVE')
                                                <span class="badge badge-danger">Active</span>
                                            @elseif($suspension->status == 'PENDING_REVIEW')
                                                <span class="badge badge-warning">Pending Review</span>
                                            @elseif($suspension->status == 'CLEARED')
                                                <span class="badge badge-success">Cleared</span>
                                            @else
                                                <span class="badge badge-secondary">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($suspension->start_date)
                                                {{ $suspension->start_date->format('d M Y') }}
                                                @if($suspension->end_date)
                                                    - {{ $suspension->end_date->format('d M Y') }}
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('suspension.show', $suspension->suspension_id) }}" class="btn btn-sm btn-info">
                                                <i class="icon-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No suspension records found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $suspensions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection