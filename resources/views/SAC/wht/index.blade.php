@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Withholding Tax Rules
                        <a href="{{ route('wht.create') }}" class="btn btn-primary float-right">
                            <i class="icon-plus2"></i> New WHT Rule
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

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Client Type</th>
                                    <th>WHT Type</th>
                                    <th>WHT Rate</th>
                                    <th>Applies To</th>
                                    <th>Active</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rules as $rule)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $rule->name }}</td>
                                        <td>{{ $rule->client_type ?? 'N/A' }}</td>
                                        <td>{{ $rule->wht_type }}</td>
                                        <td>
                                            @if($rule->wht_type === 'PERCENTAGE')
                                                {{ number_format($rule->wht_rate, 2) }}%
                                            @else
                                                {{ number_format($rule->wht_fixed_amount, 2) }} TZS
                                            @endif
                                        </td>
                                        <td>{{ $rule->applies_to }}</td>
                                        <td>
                                            @if($rule->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('wht.edit', $rule->rule_id) }}" class="btn btn-sm btn-info">
                                                <i class="icon-pencil"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No WHT rules found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $rules->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection