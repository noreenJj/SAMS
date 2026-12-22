@extends('layouts.app')

@section('title', 'My Certificates')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Certificates</span> — My Certificates</h4>
    </div>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-styled-left alert-arrow-left">{{ session('success') }}</div>
    @endif
    @if(session('fail'))
        <div class="alert alert-danger alert-styled-left alert-arrow-left">{{ session('fail') }}</div>
    @endif

    {{-- Event Info Banner --}}
    @if($eventInfo)
        <div class="panel panel-flat">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <i class="icon-calendar3 icon-3x text-primary-400"></i>
                    </div>
                    <div class="col-md-9">
                        <h5 class="no-margin"><i class="icon-calendar3"></i> Event Information</h5>
                        <p class="no-margin text-muted"><strong>{{ $eventInfo->name }}</strong></p>
                        <div class="row" style="margin-top: 10px;">
                            <div class="col-md-4">
                                <small class="text-muted">Start Date</small><br>
                                <strong>{{ \Carbon\Carbon::parse($eventInfo->start_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">End Date</small><br>
                                <strong>{{ \Carbon\Carbon::parse($eventInfo->end_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Certificates Available</small><br>
                                <strong>{{ $eventInfo->visible_date }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Visibility Warning --}}
    @if(!$canDownload)
        <div class="alert alert-info alert-styled-left alert-arrow-left">
            <i class="icon-info22"></i>
            <strong>Certificates will be available 1 day before the fair closes.</strong>
            @if($eventInfo)
                <br>
                <span>
                    <i class="icon-clock2"></i> 
                    @if($eventInfo->days_until_visible > 0)
                        {{ __('sac.certificates_available_after') }} <strong>{{ $eventInfo->days_until_visible }} {{ __('sac.days') }}</strong> 
                        ({{ $eventInfo->visible_date }})
                    @else
                        {{ __('sac.certificates_available_from') }} ({{ $eventInfo->visible_date }})
                    @endif
                </span>
            @endif
        </div>
    @else
        <div class="alert alert-success alert-styled-left alert-arrow-left">
            <i class="icon-checkmark3"></i>
            <strong>Certificates are now available for download!</strong>
            You can download your certificates below.
        </div>
    @endif

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title"><i class="icon-certificate"></i> Participation Certificates</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Certificate No</th>
                        <th>Type</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Issued</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certificates as $index => $cert)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $cert->certificate_number }}</strong></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $cert->certificate_type)) }}</td>
                            <td>{{ $cert->exhibition_year ?? '-' }}</td>
                            <td>
                                @if($cert->status == 'ISSUED')
                                    <span class="label label-success">Issued</span>
                                @elseif($cert->status == 'PENDING')
                                    <span class="label label-warning">Pending</span>
                                @else
                                    <span class="label label-default">{{ $cert->status }}</span>
                                @endif
                            </td>
                            <td>{{ $cert->issued_at ? \Carbon\Carbon::parse($cert->issued_at)->format('d M Y') : '-' }}</td>
                            <td>
                                @if($cert->status == 'ISSUED')
                                    @if($canDownload)
                                        <a href="{{ route('certificate.download', $cert->certificate_id) }}" class="btn btn-xs btn-success">
                                            <i class="icon-download4"></i> Download
                                        </a>
                                    @else
                                        <button class="btn btn-xs btn-default" onclick="alert('Certificate will be available {{ $eventInfo ? $eventInfo->visible_date : '1 day before the fair closes' }}.')">
                                            <i class="icon-lock2"></i> Locked
                                        </button>
                                    @endif
                                @endif
                                @if($cert->verification_code)
                                    <a href="{{ route('certificate.verify', $cert->verification_code) }}" class="btn btn-xs btn-info">
                                        <i class="icon-eye"></i> View
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No certificates yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection