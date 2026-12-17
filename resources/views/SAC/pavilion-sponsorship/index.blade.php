@extends('layouts.app')

@section('title', 'Pavilion Sponsorship')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Pavilion Sponsorship (Normal / Sponsored)</h4>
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
        <div class="col-md-4">
            <div class="panel panel-flat bg-blue-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($totalPavilions) }}</h2>
                    <p class="no-margin text-white">Total Pavilions</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-success-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($normalPavilions) }}</h2>
                    <p class="no-margin text-white">Normal</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-flat bg-warning-400">
                <div class="panel-body text-center">
                    <h2 class="no-margin text-white">{{ number_format($sponsoredPavilions) }}</h2>
                    <p class="no-margin text-white">Sponsored</p>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">Pavilions List</h5>
            <div class="heading-elements">
                <form method="GET" action="{{ route('pavilions.index') }}" class="form-inline">
                    <select name="sponsorship_type" class="form-control input-sm" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="NORMAL" {{ request('sponsorship_type') == 'NORMAL' ? 'selected' : '' }}>Normal</option>
                        <option value="SPONSORED" {{ request('sponsorship_type') == 'SPONSORED' ? 'selected' : '' }}>Sponsored</option>
                    </select>
                </form>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('pavilions.bulk-update') }}" id="bulkForm">
                @csrf
                <div class="form-inline" style="margin-bottom: 15px;">
                    <label>{{ __('sac.change_selected_to') }}:</label>
                    <select name="sponsorship_type" class="form-control input-sm">
                        <option value="NORMAL">Normal</option>
                        <option value="SPONSORED">Sponsored</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="icon-checkmark3"></i> Bulk Update</button>
                    <button type="button" class="btn btn-sm btn-default" onclick="selectAll()">Select All</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;"><input type="checkbox" id="checkAll" onclick="toggleAll(this)"></th>
                                <th>#</th>
                                <th>Pavilion Name</th>
                                <th>Size</th>
                                <th>Status</th>
                                <th>Sponsorship Type</th>
                                <th>Company</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pavilions as $index => $pavilion)
                                <tr>
                                    <td><input type="checkbox" name="pavilion_ids[]" value="{{ $pavilion->pavilionID }}" class="pav-checkbox"></td>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pavilion->pavilionName }}</td>
                                    <td>{{ $pavilion->pavilionSize ?? '-' }}</td>
                                    <td>
                                        @if($pavilion->bookingStatus == 'BOOKED')
                                            <span class="label label-success">Booked</span>
                                        @elseif($pavilion->bookingStatus == 'AVAILABLE')
                                            <span class="label label-info">Available</span>
                                        @else
                                            <span class="label label-default">{{ $pavilion->bookingStatus ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pavilion->sponsorship_type == 'SPONSORED')
                                            <span class="label label-warning"><i class="icon-star-full2"></i> Sponsored</span>
                                        @else
                                            <span class="label label-default">Normal</span>
                                        @endif
                                    </td>
                                    <td>{{ $pavilion->companyName ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('pavilions.toggle', $pavilion->pavilionID) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-xs {{ $pavilion->sponsorship_type == 'SPONSORED' ? 'btn-default' : 'btn-warning' }}">
                                                <i class="icon-switch"></i>
                                                {{ $pavilion->sponsorship_type == 'SPONSORED' ? 'Make Normal' : 'Make Sponsored' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted">No pavilions found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAll(checkbox) {
    var checkboxes = document.querySelectorAll('.pav-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = checkbox.checked;
    }
}

function selectAll() {
    var checkboxes = document.querySelectorAll('.pav-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = true;
    }
}
</script>
@endsection