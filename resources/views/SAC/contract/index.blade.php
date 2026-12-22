@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Contract Versions
                        <a href="{{ route('contract.create') }}" class="btn btn-primary float-right">
                            <i class="icon-plus2"></i> New Contract
                        </a>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <form method="GET" action="{{ route('contract.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="year" class="form-control" placeholder="Year" value="{{ request('year') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="document_type" class="form-control">
                                    <option value="">All Types</option>
                                    <option value="RULES" {{ request('document_type') == 'RULES' ? 'selected' : '' }}>Rules</option>
                                    <option value="CONTRACT" {{ request('document_type') == 'CONTRACT' ? 'selected' : '' }}>Contract</option>
                                    <option value="TERMS" {{ request('document_type') == 'TERMS' ? 'selected' : '' }}>Terms</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-info">Filter</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Year</th>
                                    <th>Type</th>
                                    <th>Version</th>
                                    <th>Active</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contracts as $contract)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $contract->exhibition_year }}</td>
                                        <td>{{ $contract->document_type }}</td>
                                        <td>{{ $contract->version_number }}</td>
                                        <td>
                                            @if($contract->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $contract->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('contract.show', $contract->version_id) }}" class="btn btn-sm btn-info">
                                                <i class="icon-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No contract versions found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $contracts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection