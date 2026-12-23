@extends('layouts.app')
@section('content')
<div class="container" style="padding: 20px;">
    <h2>My Bookings</h2>
    @if($myCompany)
        <div class="alert alert-info">
            <strong>Company:</strong> {{ $myCompany->companyName }}
        </div>
    @endif
    <div class="panel panel-flat">
        <div class="panel-heading"><h5>Booth Bookings ({{ count($bookings ?? []) }})</h5></div>
        <div class="panel-body">
            @if(count($bookings ?? []) > 0)
                <table class="table table-striped">
                    <thead><tr><th>Booth No</th><th>Pavilion</th><th>Size</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>{{ $b->boothNo ?? 'N/A' }}</td>
                                <td>{{ $b->pavilionName ?? 'N/A' }}</td>
                                <td>{{ $b->boothSize ?? 'N/A' }}</td>
                                <td><span class="label label-default">Booked</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No bookings yet. <a href="{{ url('/exhibition_space_booking') }}">Browse booths</a></p>
            @endif
        </div>
    </div>
</div>
@endsection