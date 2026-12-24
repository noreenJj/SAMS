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
                <h6 class="panel-title">Create Transfer Exhibitor transfere Between Booths</h6>
                <div class="heading-elements">
                    <ul class="icons-list">
                        <li><a data-action="collapse"></a></li>
                        <li><a data-action="reload"></a></li>
                        <li><a data-action="close"></a></li>
                    </ul>
                </div>
            </div>
            <div class=" panel-body">
                <div class=" row form-group">
                    <div class=" col-md-12">
                        <form action="{{ route('booking_transfer.create') }}" method="POST">
                            @csrf
                            @method('GET')
                            <label for="search-select">Select Company</label>
                            <select id="search-select" name="companyName" onchange="this.form.submit()">
                                @if ($selected)
                                    <option value="{{ $selected->companyID }}" selected>{{ $selected->registrationID }} || {{ $selected->companyName }}</option>
                                @endif
                            </select>
                        </form>
                    </div>
                </div>
                <div class="form-group">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Company Name</th>
                                <th>Allocated Space</th>
                                <th>Payment Balance</th>
                                <th>Event Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking as $company)
                                <tr>
                                    <td>{{ $company->companyName }}</td>
                                    <td>{{ $company->spaceName }}</td>
                                    <td>
                                        @if ($company->advice_note_id)
                                            <a href="{{ route('adviceNotes.show', ['adviceNote' => $company->advice_note_id]) }}">{{ $company->advice_note_id }}</a>
                                            || {{ number_format($company->total_amount - $company->amount_paid, 2) }}
                                            {{ $company->currency }}
                                        @else
                                            <span class="label label-default">No invoice</span>
                                        @endif
                                        @foreach ($extraInvoices->get($company->bookingID, []) as $extra)
                                            <div>Transfer: <a href="{{ route('adviceNotes.show', ['adviceNote' => $extra->advice_note_id]) }}">{{ $extra->advice_note_id }}</a>
                                                || {{ number_format($extra->due, 2) }} {{ $extra->currency }}
                                                @if ($extra->due >= 0.01) <strong class="text-danger">NOT PAID</strong> @endif</div>
                                        @endforeach
                                        @if ($company->unbilled >= 0.01 && $company->transferStatus !== 'UNDER_REVIEW')
                                            <div class="text-danger text-bold">Not billed: {{ number_format($company->unbilled, 2) }} {{ $company->currency }} of this space's price. Its extra invoice was cancelled.</div>
                                        @endif
                                    </td>
                                    <td>{{ $company->event_name }}</td>

                                    <td>
                                        @if (! $company->bookingID)
                                            <span class="label label-danger">Booking has no ID. Ask ICT to repair it.</span>
                                        @elseif ($company->booking_status === 'RELEASED')
                                            <span class="label label-default">Released</span>
                                        @elseif ($company->booking_status === 'ON_HOLD')
                                            <span class="label label-warning">On hold</span>
                                            <a data-toggle="modal" data-target="#reinstate{{ $company->bookingID }}" class="btn btn-default btn-xs">Reinstate</a>
                                            @include('booking.partials.release-action')
                                        @elseif ($company->transferStatus === 'UNDER_REVIEW')
                                            <span class="label label-warning">Transfer Under Review</span>
                                        @else
                                            @if ($company->transferStatus === 'APPROVED')
                                                <span class="label label-success">Transfer Approved</span>
                                            @endif
                                            <a data-toggle="modal" data-target="#transferModal" data-booking="{{ $company->bookingID }}"
                                                data-space="{{ $company->spaceName }}" data-size="{{ $company->spaceSize }}"
                                                data-covered="{{ $company->covered }}" data-currency="{{ $company->currency }}" data-vat="{{ $company->vat > 0 ? 1 : 0 }}"
                                                class="btn btn-primary">Transfer Exhibitor <i class=" icon-arrow-right13"></i></a>
                                        @endif
                                        @if ($company->bookingID && $company->booking_status === 'ACTIVE')
                                            <a data-toggle="modal" data-target="#hold{{ $company->bookingID }}" class="btn btn-warning">Put on hold</a>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                            @if ($booking->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center">
                                        {{ $selected ? $selected->companyName . ' has no space in the current event.' : 'Select a company to see its space.' }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    {{-- Outside the table: a form inside a table row gets emptied by the browser's HTML parser. --}}
                    @foreach ($booking->filter(fn ($row) => $row->bookingID) as $company)
                        @include('booking.partials.booking-status-modals')
                    @endforeach
                    @include('booking.partials.transfer-modal')
                </div>
            </div>
        </div>
    </div>



</x-app-layout>
<script>
    document.addEventListener('change', function(event) {
        if (event.target.name !== 'reason_type') {
            return;
        }
        var form = event.target.closest('form');
        var note = form.querySelector('.js-hold-note');
        var selected = event.target.options[event.target.selectedIndex];
        note.textContent = selected.getAttribute('data-note') || note.getAttribute('data-default');
    });

    // Local (TZS) and international (USD) exhibitors stay on their own side, so only those spaces are offered.
    var allSpaces = $('#transferSpace').children().clone();

    $('#transferModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        $(this).data('covered', button.data('covered'));
        $(this).data('currency', button.data('currency'));
        $(this).data('vat', button.data('vat'));
        $('#transferBookingId').val(button.data('booking'));
        $('#transferFrom').text(button.data('space') + ' (' + button.data('size') + ' m²)');
        var currency = button.data('currency');
        var spaces = allSpaces.clone();
        spaces.find('option').filter(function() {
            return $(this).data('currency') !== currency;
        }).remove();
        $('#transferSpace').empty().append(spaces.filter(function() {
            return $(this).is('option') || $(this).children().length > 0;
        }));
        $('#transferSide').text(!currency ? 'The current space has no price set, so it cannot be transferred yet.' :
            'Only ' + (currency === 'TZS' ? 'local' : 'international') + ' spaces (' + currency + ') are listed, because local and international spaces cannot be swapped.');
        $('#transferSpace').val('').trigger('change');
    });

    $('#transferSpace').on('change', function() {
        var option = $(this).find('option:selected');
        var modal = $('#transferModal');
        var money = function(amount) {
            return Number(amount).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        };
        var note = '';

        if (option.val()) {
            var price = Number(option.data('price'));
            var covered = Number(modal.data('covered'));
            var currency = option.data('currency');
            var extra = Math.round((price - covered) * 100) / 100;
            var priceLine = 'Price of the new space: ' + option.data('size') + ' m² × ' + money(option.data('rate')) + ' = ' + currency + ' ' + money(price);

            if (!price || !covered) {
                note = 'One of these spaces has no price set, so this move cannot be submitted.';
            } else if (extra >= 0.01) {
                var vat = Number(modal.data('vat')) ? Math.round(extra * 18) / 100 : 0;
                note = priceLine + '\nAlready billed for: ' + currency + ' ' + money(covered) +
                    '\nDifference: ' + currency + ' ' + money(extra) + (vat ? '\nVAT 18%: ' + currency + ' ' + money(vat) : '') +
                    '\nTHE CLIENT STILL HAS TO PAY: ' + currency + ' ' + money(extra + vat) + ' (a new invoice is created on approval)';
            } else {
                note = priceLine + '\nAlready billed for: ' + currency + ' ' + money(covered) +
                    '\nNothing more to pay. TanTrade keeps any difference.';
            }
        }
        $('#transferSizeNote').text(note);
    });
</script>
<script>
    $(document).ready(function() {
        $('#search-select').select2({
            ajax: {
                url: '{{ route('search_companies') }}', // URL for the AJAX request
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term, // Search query
                        booked: 1 // only companies with a space in the current event
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.companyID,
                                text: item.registrationID + ' || ' + item.companyName +
                                    ' || ' + item.companyPhone + ' || ' + item.companyEmail,
                            };
                        })
                    };
                },
                cache: true
            },
            placeholder: 'Search companies with a space in the current event, by name or registration number',
            minimumInputLength: 0,
        });
    });
</script>
