@extends('layouts.app')

@section('title', 'B2B Notifications Log')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Admin</span> — B2B Notifications Log</h4>
    </div>
</div>

<div class="content">
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($stats['total']) }}</h2>
                    <p class="no-margin text-white">Total Notifications</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($stats['unread']) }}</h2>
                    <p class="no-margin text-white">Unread</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($stats['meeting_requests']) }}</h2>
                    <p class="no-margin text-white">Meeting Requests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($stats['accepted']) }}</h2>
                    <p class="no-margin text-white">Accepted Meetings</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-bell2"></i> All Notifications</h5>
            <div class="heading-elements">
                <a href="{{ route('admin.b2b.dashboard') }}" class="btn btn-sm btn-default">
                    <i class="icon-arrow-left13"></i> Back
                </a>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route('admin.b2b.notifications') }}" class="form-inline" style="margin-bottom: 15px;">
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <option value="MEETING_REQUEST" {{ request('type') == 'MEETING_REQUEST' ? 'selected' : '' }}>Meeting Request</option>
                    <option value="MEETING_ACCEPTED" {{ request('type') == 'MEETING_ACCEPTED' ? 'selected' : '' }}>Meeting Accepted</option>
                    <option value="MEETING_DECLINED" {{ request('type') == 'MEETING_DECLINED' ? 'selected' : '' }}>Meeting Declined</option>
                </select>
                <select name="is_read" class="form-control">
                    <option value="">All Status</option>
                    <option value="0" {{ request('is_read') == '0' ? 'selected' : '' }}>Unread</option>
                    <option value="1" {{ request('is_read') == '1' ? 'selected' : '' }}>Read</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="icon-search4"></i> Filter</button>
                <a href="{{ route('admin.b2b.notifications') }}" class="btn btn-default">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Recipient</th>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $index => $notif)
                            <tr>
                                <td>{{ ($notifications->currentPage() - 1) * $notifications->perPage() + $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($notif->created_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <strong>{{ $notif->companyName }}</strong>
                                    <br><small class="text-muted">{{ $notif->companyEmail }}</small>
                                </td>
                                <td>
                                    @if($notif->type == 'MEETING_REQUEST')
                                        <span class="label label-info">Meeting Request</span>
                                    @elseif($notif->type == 'MEETING_ACCEPTED')
                                        <span class="label label-success">Accepted</span>
                                    @elseif($notif->type == 'MEETING_DECLINED')
                                        <span class="label label-danger">Declined</span>
                                    @else
                                        <span class="label label-default">{{ $notif->type }}</span>
                                    @endif
                                </td>
                                <td>{{ $notif->title }}</td>
                                <td><small>{{ Str::limit($notif->message, 80) }}</small></td>
                                <td>
                                    @if($notif->is_read)
                                        <span class="label label-default">Read</span>
                                    @else
                                        <span class="label label-warning">Unread</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No notifications yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $notifications->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection