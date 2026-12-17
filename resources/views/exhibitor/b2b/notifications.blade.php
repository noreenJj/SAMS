@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">B2B</span> — Notifications
            @if($unreadCount > 0)
                <span class="label label-danger">{{ $unreadCount }} new</span>
            @endif
        </h4>
        <div class="heading-elements">
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('exhibitor.b2b.mark-all-notifications-read') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="icon-checkmark3"></i> Mark All as Read
                    </button>
                </form>
            @endif
            <a href="{{ route('exhibitor.b2b.dashboard') }}" class="btn btn-sm btn-default">
                <i class="icon-arrow-left13"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-bell2"></i> Your Notifications</h5>
        </div>
        <div class="list-group no-border">
            @forelse($notifications as $notif)
                <div class="list-group-item {{ !$notif->is_read ? 'bg-info-100' : '' }}" style="padding: 15px;">
                    <div class="row">
                        <div class="col-md-1 text-center">
                            @if($notif->type == 'MEETING_REQUEST')
                                <i class="icon-bubbles4 icon-2x text-primary-400"></i>
                            @elseif($notif->type == 'MEETING_ACCEPTED')
                                <i class="icon-checkmark3 icon-2x text-success-400"></i>
                            @elseif($notif->type == 'MEETING_DECLINED')
                                <i class="icon-x icon-2x text-danger-400"></i>
                            @else
                                <i class="icon-bell2 icon-2x text-grey-400"></i>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h6 class="no-margin">
                                <strong>{{ $notif->title }}</strong>
                                @if(!$notif->is_read)
                                    <span class="label label-danger">NEW</span>
                                @endif
                            </h6>
                            <p class="no-margin text-muted">{{ $notif->message }}</p>
                            <small class="text-muted">
                                <i class="icon-clock2"></i> {{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
                            </small>
                        </div>
                        <div class="col-md-2 text-right">
                            @if($notif->link)
                                <a href="{{ $notif->link }}" class="btn btn-xs btn-primary">
                                    <i class="icon-arrow-right13"></i> View
                                </a>
                            @endif
                            @if(!$notif->is_read)
                                <form method="POST" action="{{ route('exhibitor.b2b.mark-notification-read', $notif->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-default"><i class="icon-checkmark3"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center" style="padding: 60px;">
                    <i class="icon-bell2 icon-4x text-grey-400"></i>
                    <h4 class="text-muted">No notifications yet</h4>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection