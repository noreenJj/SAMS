@extends('layouts.app')

@section('title', 'Create Penalty')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">SAC</span> — Create Penalty</h4>
    </div>
</div>

<div class="content">
    <div class="panel panel-flat">
        <div class="panel-heading">
            <h5 class="panel-title">New Penalty</h5>
        </div>
        <div class="panel-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('penalties.store') }}">
                @csrf

                {{-- Company + Event --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company <span class="text-danger">*</span></label>
                            <select name="companyID" id="companyID" class="form-control select-search" required>
                                <option value="">-- Select Company --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->companyID }}" {{ old('companyID') == $company->companyID ? 'selected' : '' }}>
                                        {{ $company->companyName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Event</label>
                            <select name="event_id" class="form-control">
                                <option value="">-- Select Event --</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->event_id }}" {{ old('event_id') == $event->event_id ? 'selected' : '' }}>
                                        {{ $event->event_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Penalty Type + Amount + Currency --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penalty Type <span class="text-danger">*</span></label>
                            <select name="penalty_type" id="penalty_type" class="form-control" required>
                                <option value="">-- Select Type --</option>
                                <option value="LATE_PAYMENT" {{ old('penalty_type') == 'LATE_PAYMENT' ? 'selected' : '' }}>Late Payment</option>
                                <option value="NO_SHOW" {{ old('penalty_type') == 'NO_SHOW' ? 'selected' : '' }}>No Show</option>
                                <option value="DAMAGE" {{ old('penalty_type') == 'DAMAGE' ? 'selected' : '' }}>Damage to Property</option>
                                <option value="RULE_VIOLATION" {{ old('penalty_type') == 'RULE_VIOLATION' ? 'selected' : '' }}>Rule Violation</option>
                                <option value="OTHER" {{ old('penalty_type') == 'OTHER' ? 'selected' : '' }}>Other (Please specify)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Currency</label>
                            <select name="currency" class="form-control">
                                <option value="TZS" {{ old('currency') == 'TZS' ? 'selected' : '' }}>TZS</option>
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Other Penalty Type (hidden by default) --}}
                <div class="row" id="other_type_row" style="display: none;">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Please specify the penalty type <span class="text-danger">*</span></label>
                            <input type="text" name="other_penalty_type" id="other_penalty_type" class="form-control" value="{{ old('other_penalty_type') }}" placeholder="e.g., Late Booth Setup, Unauthorized Modification, etc." maxlength="255">
                            <small class="text-muted">Eleza aina ya penalty kwa ufupi (max 255 characters).</small>
                        </div>
                    </div>
                </div>

                {{-- Booking (dropdown with company + space name) --}}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Booking (Optional)</label>
                            <select name="bookingID" class="form-control select-search">
                                <option value="">-- Select Booking (Booth / Pavilion) --</option>
                                @if($bookedBooths->count() > 0)
                                <optgroup label="Booths">
                                    @foreach($bookedBooths as $booth)
                                        <option value="{{ $booth->bookingID }}" {{ old('bookingID') == $booth->bookingID ? 'selected' : '' }}>
                                            {{ $booth->companyName }} — {{ $booth->space_name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                @endif
                                @if($bookedPavilions->count() > 0)
                                <optgroup label="Pavilions">
                                    @foreach($bookedPavilions as $pavilion)
                                        <option value="{{ $pavilion->bookingID }}" {{ old('bookingID') == $pavilion->bookingID ? 'selected' : '' }}>
                                            {{ $pavilion->companyName }} — {{ $pavilion->space_name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                @endif
                            </select>
                            <small class="text-muted">{{ __('sac.select_booking_hint') }}</small>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="icon-checkmark3"></i> Create Penalty</button>
                    <a href="{{ route('penalties.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript — MOJA KWA MOJA kwenye content (kwa sababu layouts.app haina @stack('scripts')) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    var penaltyType = document.getElementById('penalty_type');
    var otherRow = document.getElementById('other_type_row');
    var otherInput = document.getElementById('other_penalty_type');

    function toggleOtherField() {
        if (penaltyType.value === 'OTHER') {
            otherRow.style.display = 'block';
            otherInput.setAttribute('required', 'required');
        } else {
            otherRow.style.display = 'none';
            otherInput.removeAttribute('required');
            otherInput.value = '';
        }
    }

    if (penaltyType) {
        // Initial check (kama old value ni OTHER)
        toggleOtherField();
        // On change
        penaltyType.addEventListener('change', toggleOtherField);
    }
});
</script>
@endsection