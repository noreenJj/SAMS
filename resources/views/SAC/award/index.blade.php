@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Awards
                        <a href="{{ route('award.create') }}" class="btn btn-primary float-right">
                            <i class="icon-plus2"></i> New Award
                        </a>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Company</th>
                                    <th>Award Name</th>
                                    <th>Position</th>
                                    <th>Year</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($awards as $award)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $award->company->companyName ?? 'N/A' }}</td>
                                        <td>{{ $award->award_name }}</td>
                                        <td>{{ $award->award_position ?? 'N/A' }}</td>
                                        <td>{{ $award->exhibition_year }}</td>
                                        <td>{{ $award->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('award.show', $award->award_id) }}" class="btn btn-sm btn-info">
                                                <i class="icon-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No awards found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $awards->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection