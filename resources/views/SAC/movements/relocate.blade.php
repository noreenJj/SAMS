@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4>Relocate Exhibitor</h4>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <strong>Company:</strong> {{ $company->companyName ?? 'N/A' }}<br>
                        <strong>Booking Type:</strong> {{ $bookingType }}<br>
                        <strong>Current Space:</strong> 
                        @if($bookingType === 'booth')
                            {{ $booking->boothID }}
                        @else
                            {{ $booking->pavilionID }}
                        @endif
                    </div>

                    <form method="POST" action="{{ route('movements.relocate.post', [$bookingType, $booking->bookingID]) }}">
                        @csrf

                        <div class="form-group">
                            <label>New Space <span class="text-danger">*</span></label>
                            <select name="new_space_id" class="form-control" required>
                                <option value="">-- Select New Space --</option>
                                @foreach($availableSpaces as $space)
                                    @if($bookingType === 'booth')
                                        <option value="{{ $space->boothID }}">{{ $space->boothNo ?? $space->boothID }} — {{ $space->boothCategory ?? 'Standard' }}</option>
                                    @else
                                        <option value="{{ $space->pavilionID }}">{{ $space->pavilionName ?? $space->pavilionID }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="4" required>{{ old('reason') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Relocate</button>
                            <a href="{{ route('movements.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection