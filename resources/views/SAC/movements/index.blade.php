@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Booking Movements
                        <span class="badge badge-info float-right">Relocations, Suspensions, Releases</span>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <form method="GET" action="{{ route('movements.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="movement_type" class="form-control">
                                    <option value="">All Types</option>
                                    <option value="RELOCATED" {{ request('movement_type') == 'RELOCATED' ? 'selected' : '' }}>Relocated</option>
                                    <option value="SUSPENDED" {{ request('movement_type') == 'SUSPENDED' ? 'selected' : '' }}>Suspended</option>
                                    <option value="RELEASED" {{ request('movement_type') == 'RELEASED' ? 'selected' : '' }}>Released</option>
                                    <option value="ALLOCATED" {{ request('movement_type') == 'ALLOCATED' ? 'selected' : '' }}>Allocated</option>
                                    <option value="RE_ALLOCATED" {{ request('movement_type') == 'RE_ALLOCATED' ? 'selected' : '' }}>Re-allocated</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="company" class="form-control">
                                    <option value="">All Companies</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->companyID }}" {{ request('company') == $company->companyID ? 'selected' : '' }}>
                                            {{ $company->companyName }}
                                        </option>
                                    @endforeach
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
                                    <th>Company</th>
                                    <th>Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Reason</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movements as $movement)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $movement->company->companyName ?? 'N/A' }}</td>
                                        <td>
                                            @if($movement->movement_type == 'RELOCATED')
                                                <span class="badge badge-info">Relocated</span>
                                            @elseif($movement->movement_type == 'SUSPENDED')
                                                <span class="badge badge-warning">Suspended</span>
                                            @elseif($movement->movement_type == 'RELEASED')
                                                <span class="badge badge-success">Released</span>
                                            @elseif($movement->movement_type == 'ALLOCATED')
                                                <span class="badge badge-primary">Allocated</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $movement->movement_type }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->from_location_name ?? $movement->from_location ?? '-' }} ({{ $movement->from_type ?? '-' }})</td>
                                        <td>{{ $movement->to_location_name ?? $movement->to_location ?? '-' }} ({{ $movement->to_type ?? '-' }})</td>
                                        <td>{{ $movement->reason ?? '-' }}</td>
                                        <td>{{ $movement->created_at ? $movement->created_at->format('d M Y H:i') : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No movements found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $movements->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection