<x-app-layout>
    <title>{{ env('APP_NAME') }} | Booking Transfer</title>
    <!-- dashboard -->
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="#"><i class=" icon-home position-left"></i>Home</a></li>
                <li class="active">View All Booked space</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">
        <div class="panel panel-white">
            <div class="panel-heading">
                <h5 class="panel-title">Spaces on hold, waiting for a decision ({{ $onHold->count() }})</h5>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-bold">Company Name</th>
                            <th class="text-bold">Space</th>
                            <th class="text-bold">Reason</th>
                            <th class="text-bold">Reference</th>
                            <th class="text-bold">Put on hold by</th>
                            <th class="text-bold text-center">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($onHold as $company)
                            @php $hold = $holds->get($company->bookingID); @endphp
                            <tr>
                                <td>{{ $company->companyName }}</td>
                                <td>{{ $company->spaceName }}</td>
                                <td>{{ $hold ? (\App\Models\booking\BookingMovement::REASONS[$hold->reason_type] ?? $hold->reason_type) : '' }}</td>
                                <td>{{ $hold->reference ?? '' }}</td>
                                <td>{{ $hold ? $hold->first_name . ' ' . $hold->last_name . ', ' . $hold->created_at->format('d M Y H:i') : '' }}</td>
                                <td class="text-center">
                                    @can('suspend-booking')
                                        <a data-toggle="modal" data-target="#reinstate{{ $company->bookingID }}" class="btn btn-default btn-xs">Reinstate</a>
                                    @endcan
                                    @include('booking.partials.release-action')
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No spaces are on hold.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                @foreach ($onHold as $company)
                    @include('booking.partials.booking-status-modals')
                @endforeach
            </div>
        </div>
        <div class="panel panel-white">
            <div>
                <div class="panel-heading">
                    <h5 class="panel-title">Booking Transfer List</h5>
                    <div class="heading-elements">
                        <ul class="icons-list">
                            <a href="{{ route('booking_transfer.create') }}" class=" btn btn-primary">New Booking
                                Transfer <i class=" icon icon-plus-circle2"></i></a>
                        </ul>
                    </div>
                </div>
                <div class=" panel-body">
                    <div class=" form-group">
                        <label>Event</label>
                        <p class="text-bold">{{ $event->event_name ?? 'No current event is set.' }}</p>
                    </div>
                    <div class=" form-group">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class=" text-bold">#</th>
                                    <th class=" text-bold">Company Name</th>
                                    <th class=" text-bold">Moved From</th>
                                    <th class=" text-bold">Transfered To</th>
                                    <th class=" text-center text-bold">Transfer Status</th>
                                    <th class=" text-center text-bold"> Transfer reansons</th>
                                    <th class=" text-center text-bold"> Requested By</th>
                                    <th class=" text-bold text-center">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transfers as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->companyName }}</td>
                                        <td>{{ $item->oldSpace }}</td>
                                        <td>{{ $item->newSpace }}</td>
                                        <td class=" text-center">
                                            <b>{{ $item->transferStatus }}</b>
                                        </td>
                                        <td>
                                            {{ $item->transferReasons }}
                                        </td>
                                        <td>
                                            {{ $item->first_name }} - {{ $item->last_name }}

                                        </td>
                                        <td class=" text-center">

                                            @if ($item->transferStatus == 'UNDER_REVIEW')
                                                @if ($item->transferredBy != Auth::user()->user_uuid)
                                                    <a data-toggle="modal" data-target="#approve{{ $item->bookingID }}"
                                                        class=" btn btn-primary">Review Transfer</a>
                                                @else
                                                    <span class="label label-warning">Transfer Under Review</span>
                                                @endif
                                            @elseif ($item->transferStatus == 'APPROVED')
                                                <span class="label label-success">Transfer Approved</span>
                                            @endif


                                        </td>
                                    </tr>

                                    {{-- ADVICE NOTE --}}
                                    <div id="approve{{ $item->bookingID }}" class="modal fade" aria-modal="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                    <h5 class="modal-title">REVIEW TRANSFER: {{ $item->oldSpace }} TO {{ $item->newSpace }}</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <form
                                                        action="{{ route('booking_transfer.update', ['booking_transfer' => $item->bookingID]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="source" value="2">
                                                        <div class=" form-group col-md-12">
                                                            <label>Transfer reasons <i
                                                                    class=" text-danger">*</i></label>
                                                            <p class=" text-bold">
                                                                {{ $item->transferReasons }}
                                                            </p>
                                                        </div>
                                                        @if ($item->extraNote ?? false)
                                                            <div class=" form-group col-md-12">
                                                                <p class=" text-bold text-warning">{{ $item->extraNote }}</p>
                                                            </div>
                                                        @endif
                                                        <div class=" form-group col-md-12">
                                                            <label> Select your Decision <i
                                                                    class=" text-danger">*</i></label>
                                                            <select name="transferStatus" class=" form-control" required>
                                                                <option value="">Select Decision . . . .</option>
                                                                <option value="APPROVED">APPROVED: keep the exhibitor in the new space</option>
                                                                <option value="REJECTED">REJECTED: move the exhibitor back to the original space</option>
                                                            </select>
                                                        </div>


                                                        <div class=" text-right">
                                                            <button type="button" data-dismiss="modal"
                                                                class=" btn btn-secondary">Close</button>
                                                            <button type="submit" class="btn btn-success ml-20">Save Decision</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- ADVICE NOTE --}}


                                    {{-- ADVICE NOTE --}}
                                    <div id="transfer{{ $item->bookingID }}" class="modal fade" aria-modal="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary">
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                    <h5 class="modal-title">TRANSFER BOOKING INFORMATION</h5>
                                                </div>
                                                <div class="modal-body">
                                                    <form
                                                        action="{{ route('booking_transfer.update', ['booking_transfer' => $item->bookingID]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class=" form-group col-md-12">
                                                            <label>To New Booth <i class=" text-danger">*</i></label>
                                                            <select name="boothId" class=" form-control">
                                                                <option value="">Select Booth . . . .</option>
                                                                {{-- @foreach ($booths as $booth)
                                                                <option value="{{ $booth->boothID }}">
                                                                    {{ $booth->boothNo }}</option>
                                                            @endforeach --}}
                                                            </select>
                                                        </div>
                                                        <div class=" form-group col-md-12">
                                                            <label>Transfer reasons <i
                                                                    class=" text-danger">*</i></label>
                                                            <textarea name="transferReasons" class=" form-control" required>{{ $item->transferReasons }}</textarea>
                                                        </div>

                                                        <div class=" text-right">
                                                            <button type="button" data-dismiss="modal"
                                                                class=" btn btn-secondary">Close</button>
                                                            <button type="submit" class="btn btn-success ml-20"
                                                                @if ($item->transferStatus > 1) disabled @endif>Transfer
                                                                Exhibitor</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- ADVICE NOTE --}}
                                @endforeach
                                @if ($transfers->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center">No transfers for this event yet.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
<script type="text/javascript" src="{{ asset('assets/js/pages/form_multiselect.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/uniform.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/notifications/pnotify.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/bootstrap_multiselect.js') }}"></script>
