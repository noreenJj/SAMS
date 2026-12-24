{{-- One modal shared by every row: the list of spaces is long, so it is not repeated per booking. --}}
<div id="transferModal" class="modal fade" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h5 class="modal-title">TRANSFER EXHIBITOR TO ANOTHER SPACE</h5>
            </div>
            <div class="modal-body">
                <form action="{{ route('booking_transfer.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="bookingId" id="transferBookingId">
                    <p>From: <strong id="transferFrom"></strong></p>
                    <p>The exhibitor moves as soon as you submit, and a second officer then approves or rejects the move. When it is approved, the invoice shows the new space, and its amounts stay the same. If the new space costs more, approval creates a separate invoice for the difference. If it costs less, TanTrade keeps the difference.</p>
                    <div class="form-group">
                        <label>Move to <i class="text-danger">*</i></label>
                        <span class="help-block" id="transferSide"></span>
                        <select name="newBoothId" id="transferSpace" class="form-control" required>
                            <option value="">Select a space</option>
                            @foreach ($spaces->where('space_status', 'UNRESERVED')->groupBy('category') as $category => $items)
                                <optgroup label="Free: {{ $category }}">
                                    @foreach ($items as $space)
                                        <option value="{{ $space->id }}" data-size="{{ $space->size }}" data-price="{{ $space->price }}" data-rate="{{ $space->rate }}" data-currency="{{ $space->currency }}">{{ $space->label }} ({{ $space->size }} m²){{ $space->pavilion ? ', '.$space->pavilion : '' }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                            @foreach ($spaces->where('space_status', 'RESERVED')->groupBy('category') as $category => $items)
                                <optgroup label="Reserved: {{ $category }}">
                                    @foreach ($items as $space)
                                        <option value="{{ $space->id }}" data-size="{{ $space->size }}" data-price="{{ $space->price }}" data-rate="{{ $space->rate }}" data-currency="{{ $space->currency }}">{{ $space->label }} ({{ $space->size }} m²){{ $space->pavilion ? ', '.$space->pavilion : '' }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <span class="help-block text-bold" id="transferSizeNote" style="white-space: pre-line"></span>
                    </div>
                    <div class="form-group">
                        <label>Reason for the transfer <i class="text-danger">*</i></label>
                        <textarea name="transferReasons" class="form-control" required></textarea>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Transfer Exhibitor <i class="icon-arrow-right13"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
