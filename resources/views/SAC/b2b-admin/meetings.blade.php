@extends('layouts.app')

@section('title', 'B2B Meeting Requests')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Admin</span> — B2B Meeting Requests</h4>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">All Meeting Requests</h5>
            <div class="heading-elements">
                <a href="{{ route('admin.b2b.dashboard') }}" class="btn btn-sm btn-default">
                    <i class="icon-arrow-left13"></i> Back to Dashboard
                </a>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('admin.b2b.meetings') }}" class="form-inline" style="margin-bottom: 15px;">
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="ACCEPTED" {{ request('status') == 'ACCEPTED' ? 'selected' : '' }}>Accepted</option>
                    <option value="DECLINED" {{ request('status') == 'DECLINED' ? 'selected' : '' }}>Declined</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('admin.b2b.meetings') }}" class="btn btn-default">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Requester</th>
                            <th>Target</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($meetings as $index => $meeting)
                            <tr>
                                <td>{{ ($meetings->currentPage() - 1) * $meetings->perPage() + $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($meeting->created_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <strong>{{ $meeting->requester_name }}</strong>
                                    <br><small class="text-muted">{{ $meeting->requester_email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $meeting->target_name }}</strong>
                                    <br><small class="text-muted">{{ $meeting->target_email }}</small>
                                </td>
                                <td>
                                    <small>{{ Str::limit($meeting->message, 100) }}</small>
                                </td>
                                <td>
                                    @if($meeting->status == 'PENDING')
                                        <span class="label label-warning">PENDING</span>
                                    @elseif($meeting->status == 'ACCEPTED')
                                        <span class="label label-success">ACCEPTED</span>
                                    @elseif($meeting->status == 'DECLINED')
                                        <span class="label label-danger">DECLINED</span>
                                    @else
                                        <span class="label label-default">{{ $meeting->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No meeting requests yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $meetings->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection