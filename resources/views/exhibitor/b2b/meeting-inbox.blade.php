@extends('layouts.app')

@section('title', 'B2B Meetings')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Meetings Inbox</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- Statistics --}}
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $pendingIncoming }}</h2>
                    <p class="no-margin text-white">Pending Incoming</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $acceptedIncoming }}</h2>
                    <p class="no-margin text-white">Accepted</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-info-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $totalSent }}</h2>
                    <p class="no-margin text-white">Sent Requests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-flat bg-primary-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ $remaining }}</h2>
                    <p class="no-margin text-white">Remaining This Month</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="panel panel-flat">
        <div class="panel-heading">
            <ul class="nav nav-tabs nav-tabs-solid">
                <li class="active">
                    <a href="#incoming" data-toggle="tab">
                        <i class="icon-inbox"></i> Incoming 
                        @if($pendingIncoming > 0)
                            <span class="label label-danger">{{ $pendingIncoming }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="#outgoing" data-toggle="tab">
                        <i class="icon-paperplane"></i> Outgoing ({{ $outgoing->total() }})
                    </a>
                </li>
            </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">
                {{-- INCOMING TAB --}}
                <div class="tab-pane fade in active" id="incoming">
                    @if($incoming->count() > 0)
                        @foreach($incoming as $meeting)
                            <div class="panel panel-flat" style="margin-bottom: 15px; border-left: 4px solid 
                                @if($meeting->status == 'PENDING') #f0ad4e
                                @elseif($meeting->status == 'ACCEPTED') #5cb85c
                                @else #d9534f
                                @endif;">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h5 class="no-margin">
                                                <i class="icon-user"></i> {{ $meeting->requester_name }}
                                                @if($meeting->status == 'PENDING')
                                                    <span class="label label-warning">NEW</span>
                                                @elseif($meeting->status == 'ACCEPTED')
                                                    <span class="label label-success">ACCEPTED</span>
                                                @elseif($meeting->status == 'DECLINED')
                                                    <span class="label label-danger">DECLINED</span>
                                                @endif
                                            </h5>
                                            <p class="text-muted no-margin">
                                                <i class="icon-location4"></i> {{ $meeting->requester_country ?? 'Country not set' }}
                                            </p>
                                            <p class="text-muted no-margin">
                                                <i class="icon-clock2"></i> {{ \Carbon\Carbon::parse($meeting->created_at)->format('d M Y H:i') }}
                                            </p>
                                            <div class="alert alert-default" style="margin-top: 10px; margin-bottom: 10px;">
                                                <i class="icon-quote"></i> {{ $meeting->message }}
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <a href="{{ route('exhibitor.b2b.view-meeting', $meeting->id) }}" class="btn btn-sm btn-info">
                                                <i class="icon-eye"></i> View Details
                                            </a>
                                            @if($meeting->status == 'PENDING')
                                                <br><br>
                                                <button type="button" class="btn btn-success btn-sm btn-block" data-toggle="modal" data-target="#acceptModal{{ $meeting->id }}">
                                                    <i class="icon-checkmark3"></i> Accept
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-block" data-toggle="modal" data-target="#declineModal{{ $meeting->id }}">
                                                    <i class="icon-x"></i> Decline
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Accept Modal --}}
                            <div id="acceptModal{{ $meeting->id }}" class="modal fade" aria-modal="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h5 class="modal-title text-white">Accept Meeting Request</h5>
                                        </div>
                                        <form method="POST" action="{{ route('exhibitor.b2b.respond-meeting', $meeting->id) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="ACCEPTED">
                                            <div class="modal-body">
                                                <p>Accept meeting request from <strong>{{ $meeting->requester_name }}</strong>?</p>
                                                <div class="form-group">
                                                    <label>Response Message (Optional)</label>
                                                    <textarea name="response_message" class="form-control" rows="3" placeholder="e.g., Looking forward to meeting you!"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success"><i class="icon-checkmark3"></i> Accept</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Decline Modal --}}
                            <div id="declineModal{{ $meeting->id }}" class="modal fade" aria-modal="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h5 class="modal-title text-white">Decline Meeting Request</h5>
                                        </div>
                                        <form method="POST" action="{{ route('exhibitor.b2b.respond-meeting', $meeting->id) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="DECLINED">
                                            <div class="modal-body">
                                                <p>Decline meeting request from <strong>{{ $meeting->requester_name }}</strong>?</p>
                                                <div class="form-group">
                                                    <label>Reason (Optional)</label>
                                                    <textarea name="response_message" class="form-control" rows="3" placeholder="e.g., Not interested at this time"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger"><i class="icon-x"></i> Decline</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="text-center">
                            {{ $incoming->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="icon-inbox icon-3x"></i>
                            <h4>No incoming meeting requests</h4>
                            <p>When other companies request meetings with you, they'll appear here.</p>
                        </div>
                    @endif
                </div>

                {{-- OUTGOING TAB --}}
                <div class="tab-pane fade" id="outgoing">
                    @if($outgoing->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Target Company</th>
                                        <th>Message</th>
                                        <th>Sent</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($outgoing as $meeting)
                                        <tr>
                                            <td><strong>{{ $meeting->target_name }}</strong></td>
                                            <td><small>{{ Str::limit($meeting->message, 60) }}</small></td>
                                            <td>{{ \Carbon\Carbon::parse($meeting->created_at)->format('d M Y') }}</td>
                                            <td>
                                                @if($meeting->status == 'PENDING')
                                                    <span class="label label-warning">PENDING</span>
                                                @elseif($meeting->status == 'ACCEPTED')
                                                    <span class="label label-success">ACCEPTED</span>
                                                @elseif($meeting->status == 'DECLINED')
                                                    <span class="label label-danger">DECLINED</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('exhibitor.b2b.view-meeting', $meeting->id) }}" class="btn btn-xs btn-info">
                                                    <i class="icon-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            {{ $outgoing->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <i class="icon-paperplane icon-3x"></i>
                            <h4>No sent requests</h4>
                            <p>Go to "Find Partners" to send meeting requests.</p>
                            <a href="{{ route('exhibitor.b2b.matches') }}" class="btn btn-primary">
                                <i class="icon-users"></i> Find Partners
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection