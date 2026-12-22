@extends('layouts.app')

@section('title', 'Meeting Details')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Meeting Details</h4>
        <div class="heading-elements">
            <a href="{{ route('exhibitor.b2b.meeting-inbox') }}" class="btn btn-sm btn-default">
                <i class="icon-arrow-left13"></i> Back to Inbox
            </a>
        </div>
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
        <div class="col-md-8">
            <div class="panel panel-flat">
                <div class="panel-heading">
                    <h5 class="panel-title">
                        <i class="icon-bubbles4"></i> Meeting Request
                        @if($meeting->status == 'PENDING')
                            <span class="label label-warning">PENDING</span>
                        @elseif($meeting->status == 'ACCEPTED')
                            <span class="label label-success">ACCEPTED</span>
                        @elseif($meeting->status == 'DECLINED')
                            <span class="label label-danger">DECLINED</span>
                        @endif
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-semibold">From (Requester)</h6>
                            <div class="well">
                                <p><strong>{{ $meeting->requester_name }}</strong></p>
                                <p><i class="icon-envelop"></i> {{ $meeting->requester_email ?? 'N/A' }}</p>
                                <p><i class="icon-location4"></i> {{ $meeting->requester_country ?? '-' }}, {{ $meeting->requester_region ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-semibold">To (Target)</h6>
                            <div class="well">
                                <p><strong>{{ $meeting->target_name }}</strong></p>
                                <p><i class="icon-envelop"></i> {{ $meeting->target_email ?? 'N/A' }}</p>
                                <p><i class="icon-location4"></i> {{ $meeting->target_country ?? '-' }}, {{ $meeting->target_region ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <h6 class="text-semibold" style="margin-top: 20px;">Message</h6>
                    <div class="alert alert-default">
                        <p style="white-space: pre-wrap;">{{ $meeting->message }}</p>
                    </div>

                    <p class="text-muted">
                        <i class="icon-clock2"></i> Sent: {{ \Carbon\Carbon::parse($meeting->created_at)->format('d M Y H:i') }}
                        @if($meeting->responded_at)
                            <br><i class="icon-checkmark3"></i> Responded: {{ \Carbon\Carbon::parse($meeting->responded_at)->format('d M Y H:i') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($isTarget && $meeting->status === 'PENDING')
                <div class="panel panel-flat">
                    <div class="panel-heading">
                        <h5 class="panel-title">Respond</h5>
                    </div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('exhibitor.b2b.respond-meeting', $meeting->id) }}" style="margin-bottom: 10px;">
                            @csrf
                            <input type="hidden" name="action" value="ACCEPTED">
                            <div class="form-group">
                                <label>Response Message</label>
                                <textarea name="response_message" class="form-control" rows="2" placeholder="Optional"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="icon-checkmark3"></i> Accept Meeting
                            </button>
                        </form>
                        <hr>
                        <form method="POST" action="{{ route('exhibitor.b2b.respond-meeting', $meeting->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="DECLINED">
                            <div class="form-group">
                                <label>Decline Reason</label>
                                <textarea name="response_message" class="form-control" rows="2" placeholder="Optional"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block">
                                <i class="icon-x"></i> Decline
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($meeting->status === 'ACCEPTED')
                <div class="panel panel-flat bg-success-300">
                    <div class="panel-body text-center">
                        <i class="icon-checkmark3 icon-3x text-white"></i>
                        <h4 class="text-white">Meeting Accepted</h4>
                        <p class="text-white no-margin">Contact the other party directly:</p>
                        @if($isTarget)
                            <p class="text-white"><strong>{{ $meeting->requester_email }}</strong></p>
                        @else
                            <p class="text-white"><strong>{{ $meeting->target_email }}</strong></p>
                        @endif
                    </div>
                </div>
            @endif

            @if($meeting->status === 'DECLINED')
                <div class="panel panel-flat bg-danger-300">
                    <div class="panel-body text-center">
                        <i class="icon-x icon-3x text-white"></i>
                        <h4 class="text-white">Meeting Declined</h4>
                    </div>
                </div>
            @endif

            @if($isRequester && $meeting->status === 'PENDING')
                <div class="alert alert-info">
                    <i class="icon-clock2"></i> Waiting for {{ $meeting->target_name }} to respond to your request.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection