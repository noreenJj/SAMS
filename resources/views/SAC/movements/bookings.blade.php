@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>All Bookings
                        <span class="badge badge-info float-right">Booths & Pavilions</span>
                    </h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('fail'))
                        <div class="alert alert-danger">{{ session('fail') }}</div>
                    @endif

                    <!-- Booths -->
                    <h5>Booked Booths</h5>
                    @if($booths->count() > 0)
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Company</th>
                                        <th>Booth</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($booths as $booth)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $booth->company->companyName ?? 'N/A' }}</td>
                                            <td>{{ $booth->boothID }}</td>
                                            <td>{{ $booth->exhibition_year }}</td>
                                            <td>
                                                @if($booth->booking_status == 'SUSPENDED')
                                                    <span class="badge badge-warning">Suspended</span>
                                                @elseif($booth->booking_status == 'RELEASED')
                                                    <span class="badge badge-success">Released</span>
                                                @else
                                                    <span class="badge badge-primary">{{ $booth->booking_status ?? 'Active' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('movements.relocate', ['booth', $booth->bookingID]) }}" class="btn btn-sm btn-primary">
                                                        <i class="icon-location4"></i> Relocate
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#suspend{{ $booth->bookingID }}">
                                                        <i class="icon-pause2"></i> Suspend
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#release{{ $booth->bookingID }}">
                                                        <i class="icon-play3"></i> Release
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $booths->links() }}
                    @else
                        <p class="text-muted">No booked booths</p>
                    @endif

                    <!-- Pavilions -->
                    <h5>Booked Pavilions</h5>
                    @if($pavilions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Company</th>
                                        <th>Pavilion</th>
                                        <th>Year</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pavilions as $pavilion)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $pavilion->company->companyName ?? 'N/A' }}</td>
                                            <td>{{ $pavilion->pavilionID }}</td>
                                            <td>{{ $pavilion->exhibition_year }}</td>
                                            <td>
                                                @if($pavilion->transferStatus == 'SUSPENDED')
                                                    <span class="badge badge-warning">Suspended</span>
                                                @elseif($pavilion->transferStatus == 'RELEASED')
                                                    <span class="badge badge-success">Released</span>
                                                @else
                                                    <span class="badge badge-primary">{{ $pavilion->transferStatus ?? 'Active' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('movements.relocate', ['pavilion', $pavilion->bookingID]) }}" class="btn btn-sm btn-primary">
                                                        <i class="icon-location4"></i> Relocate
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#suspendPav{{ $pavilion->bookingID }}">
                                                        <i class="icon-pause2"></i> Suspend
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#releasePav{{ $pavilion->bookingID }}">
                                                        <i class="icon-play3"></i> Release
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $pavilions->links() }}
                    @else
                        <p class="text-muted">No booked pavilions</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection