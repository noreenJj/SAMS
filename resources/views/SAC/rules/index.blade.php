@extends('layouts.app')

@section('title', 'Participation Rules')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Participation Rules</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger">{{ session('fail') }}</div>
    @endif

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">{{ $rules->document_type }} (v{{ $rules->version_number }})</h5>
        </div>
        <div class="panel-body">
            @if($rules->created_at)
                <p class="text-muted"><i class="icon-clock2"></i> Last updated: {{ \Carbon\Carbon::parse($rules->created_at)->format('d M Y') }}</p>
            @endif

            <div style="white-space: pre-wrap; background: #f9f9f9; padding: 20px; border-radius: 8px; max-height: 500px; overflow-y: auto;">
                {{ $rules->content }}
            </div>

            @if(auth()->user()->account_type == 2)
                <hr>
                <form method="POST" action="{{ route('rules.accept') }}" style="margin-top: 20px;">
                    @csrf
                    <input type="hidden" name="version_number" value="{{ $rules->version_number }}">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="accepted" value="1" required>
                            I have read and accept the participation rules (v{{ $rules->version_number }})
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-checkmark3"></i> Accept Rules
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection