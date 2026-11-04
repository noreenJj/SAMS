@php $held = $holds->get($company->bookingID); @endphp

@if (($company->booking_status ?? 'ACTIVE') === 'ACTIVE')
    <div id="hold{{ $company->bookingID }}" class="modal fade" aria-modal="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h5 class="modal-title">PUT ON HOLD: {{ $company->spaceName }}</h5>
                </div>
                <div class="modal-body">
                    <form action="{{ route('booking.hold', ['bookingId' => $company->bookingID]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <p><strong>{{ $company->companyName }}</strong></p>
                        <p class="js-hold-note" data-default="{{ \App\Models\booking\BookingMovement::HOLD_NOTE }}">{{ \App\Models\booking\BookingMovement::HOLD_NOTE }}</p>
                        <div class="form-group">
                            <label>Reason <i class="text-danger">*</i></label>
                            <select name="reason_type" class="form-control" required>
                                <option value="">Select a reason</option>
                                @foreach (\App\Models\booking\BookingMovement::REASONS as $value => $label)
                                    <option value="{{ $value }}" data-note="{{ \App\Models\booking\BookingMovement::REASON_NOTES[$value] }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Letter or decision reference <i class="text-danger">*</i></label>
                            <input type="text" name="reference" class="form-control" maxlength="191" required>
                        </div>
                        <div class="form-group">
                            <label>Details <i class="text-danger">*</i></label>
                            <textarea name="reason" class="form-control" maxlength="2000" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Scanned letter or decision, PDF or image, up to 5 MB <i class="text-danger">*</i></label>
                            <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">Put on hold</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@elseif ($company->booking_status === 'ON_HOLD')
    @foreach (['reinstate' => ['Reinstate', 'bg-primary', 'btn-primary', 'The booking becomes active again.'], 'release' => ['Release space', 'bg-danger', 'btn-danger', 'Another client will be able to book this space. This cannot be undone, and the invoice does not change.']] as $move => [$label, $header, $button, $note])
        <div id="{{ $move }}{{ $company->bookingID }}" class="modal fade" aria-modal="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header {{ $header }}">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h5 class="modal-title">{{ strtoupper($label) }}: {{ $company->spaceName }}</h5>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('booking.'.$move, ['bookingId' => $company->bookingID]) }}" method="POST">
                            @csrf
                            <p>{{ $note }}</p>
                            @if ($held)
                                <p class="text-muted">
                                    On hold: {{ \App\Models\booking\BookingMovement::REASONS[$held->reason_type] ?? $held->reason_type }}<br>
                                    Reference: {{ $held->reference }}<br>
                                    {{ $held->reason }}
                                </p>
                            @endif
                            <div class="form-group">
                                <label>Details <i class="text-danger">*</i></label>
                                <textarea name="reason" class="form-control" maxlength="2000" required></textarea>
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn {{ $button }}">{{ $label }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
