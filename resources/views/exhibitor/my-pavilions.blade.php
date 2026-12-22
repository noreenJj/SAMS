@extends('layouts.app')
@section('content')
<div class="container" style="padding: 20px;">
    <h2>My Pavilions</h2>
    <div class="panel panel-flat">
        <div class="panel-heading"><h5>Pavilion Bookings ({{ count($pavilions ?? []) }})</h5></div>
        <div class="panel-body">
            @if(count($pavilions ?? []) > 0)
                <table class="table table-striped">
                    <thead><tr><th>Pavilion</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($pavilions as $p)
                            <tr><td>{{ $p->pavilionName ?? 'N/A' }}</td><td>Booked</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No pavilion bookings yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection