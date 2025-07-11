<x-app-layout>
    <title>{{ env('APP_NAME') }} | Booking</title>
    {{-- page header --}}
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>
        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="#"><i class=" icon-home position-left"></i>Home</a></li>
                <li class="active">Make booking</li>
            </ul>

            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>
    </div>
    <!-- /page header -->

    <!-- Content area -->
    <div class="content">
        <!-- Media library -->
        <div class="panel panel-white">
            <div class=" panel-body">

                @foreach ($pavilions as $item)
                @endforeach
                {{-- Error or success messages --}}
                <div class=" form-group">
                    <div class="row">
                        <div class=" form-group col-md-12">
                            <h2 class=" text-uppercase text-center text-muted"><b>SELECTED PAVILION - {{ $item->pavilionName }}</b></h2>
                        </div>
                        <div class=" col-md-3">
                            <b>COLOR MEANING</b>
                            <br>
                             <label style="padding: 1%;background-color:RGB(211, 211, 211);color:black">BOOKED SPACE</label>
                            <label style="padding: 1%;background-color:RGB(0, 255, 0);color:black">AVAILABLE SPACE</label>
                        </div>
                        <div class=" col-md-9">

                            <div class="allowedCategories">
                                <div class=" row form-group companyReg">
                                    <div class="media-link cursor-pointer p-5" data-toggle="collapse" data-target="#allowedCategories"
                                        style="border: 1px solid rgb(213, 238, 235)">
                                        <h5>
                                            <div class="media-left"><b><i class=" icon-warning text-warning" style="font-size:20px"></i></b>
                                            </div>
                                            <div class="media-body">
                                                <div class="media-heading text-bold text-warning">
                                                    <b class=" text-warning">NOTE!</b>
                                                    Ensure your company or institution sector or Category is among the allowed sectors in this pavilion.
                                                   </div>
                                                <span class="text-muted">
                                                    Click here to view the list of companies or institutions which are allowed to exhibit in this pavilion before your booking is rejected.
                                                </span>
                                            </div>
                                            <div class="media-right media-middle text-nowrap">
                                                <i class=" icon-arrow-right13 text-bold text-primary display-block"></i>
                                            </div>
                                        </h5>
                                    </div>
                   
                                    <div class="collapse" id="allowedCategories">
                                        <div class="contact-details">
                                            <ul class="list-extended list-unstyled list-icons">
                                                <div class="text-uppercase">
                                                     {{ $item->allowedForBooking }}
                                                </div>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                           


                           
                        </div>
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <div class=" row">

                            <div class=" col-md-6 mb-20">
                                <label>Company / Institution Name <i class=" text-danger">*</i></label>
                                <select id="search-select" name="company_name" required>
                                </select>
                            </div>
                            <div class=" col-md-6 text-right">
                                <br>
                                <button type=" submit" class=" btn btn-primary btn-ladda btn-ladda-spinner">Book
                                    Selected Space <i class=" icon-arrow-right13"></i></button>
                            </div>
                            
                        </div>
                        @if ($number_of_booths > 0)
                            <div class=" form-group col-md-12">
                                
                                <div class=" col-md-12 table-responsive">
                                    @if (strtoupper($item->pavilionName)=='KARUME HALL')
                                    @include('space.FloorPlans.KarumeHall')
                                    @elseif (strtoupper($item->pavilionName)=='MANYARA PAVILION' || strtoupper($item->pavilionName)=='MIKUMI PAVILION')
                                    @include('space.FloorPlans.40StandPavilions')
                                    @elseif (strtoupper($item->pavilionName)=='KILIMANJARO HALL')
                                    @include('space.FloorPlans.KilimanjaroHall')
                                    @elseif (strtoupper($item->pavilionName)=='KIJIJI CHA WIZARA YA UTAMADUNI SANAA NA MICHEZO')
                                    @include('space.FloorPlans.117Booth')
                                    @else
                                    @include('space.FloorPlans.FourTierFloorMap')
                                    @endif
                                    

                                </div>


                            </div>
                        @else
                            {{-- ########### WHOLE PAVILION BOOKING ############ --}}
                            <div class=" col-md-12">

                                @foreach ($pavilions as $space)
                                    <div class=" col-md-12">
                                        <h1 style="font-size: 4vmin">{{ $space->pavilionName }}</h1>
                                        <input type="hidden" name="spaceName[]" value="{{ $id }}"
                                            class=" form-check">
                                    </div>
                                @endforeach



                                @php $i=0; @endphp
                                @foreach ($bookingStatus as $value)
                                    @php $i++; @endphp
                                @endforeach

                                @if ($i == 0)
                                    
                                @else
                                    @if (Auth::user()->account_type == 1)
                                        <h2>BOOKED By: {{ $value->companyName }}</h2>
                                        <h2>Invoice No: <a
                                                href="{{ route('adviceNotes.show', ['adviceNote' => $value->advice_note_id]) }}">{{ $value->advice_note_id }}</a>
                                        </h2>
                                        <h2>Invoice Amount: {{ number_format($value->total_amount, 2) }}
                                            {{ $value->currency }}</h2>
                                        <h2>Balance Amount: <b
                                                class=" text-warning">{{ number_format($value->balance, 2) }}
                                                {{ $value->currency }}</b></h2>
                                    @elseif (Auth::user()->account_type == 2)
                                        {{-- IF IS THE ONE BOOKED SHOW DETAILS --}}

                                        @if (Auth::user()->user_uuid == $value->companyID)
                                            <h2>BOOKED By: {{ $value->companyName }}</h2>
                                            <h2>Invoice No: <a
                                                    href="{{ route('adviceNotes.show', ['adviceNote' => $value->advice_note_id]) }}">{{ $value->advice_note_id }}</a>
                                            </h2>
                                            <h2>Invoice Amount: {{ number_format($value->total_amount, 2) }}
                                                {{ $value->currency }}</h2>
                                            <h2>Balance Amount: <b
                                                    class=" text-warning">{{ number_format($value->balance, 2) }}
                                                    {{ $value->currency }}</b></h2>
                                            @if ($value->balance > 0)
                                                <div
                                                    style="border:10px solid rgb(255, 0, 0);text-align:center;font-size:3vmin;font-family:monospace">
                                                    <b>UNVERIFIED EXHIBITOR</b>
                                                </div>
                                            @elseif ($value->balance <= 0)
                                                <div
                                                    style="border:10px solid green;text-align:center;font-size:3vmin;font-family:monospace">
                                                    <b>VERIFIED EXHIBITOR</b>
                                                </div>
                                            @endif
                                        @else
                                            <h1 style="font-size: 3vmin; color:red">
                                                Space is already Booked Please select other Space.
                                            </h1>
                                        @endif

                                    @endif


                                @endif

                                
                    
                </div>
                @endif

                <div class=" row">
                    <input type="hidden" name="space" value="booth">
                    <div class=" col-md-12 mt-20 text-right">
                        <button type=" submit" class=" btn btn-primary btn-ladda btn-ladda-spinner">Book
                            Selected Space <i class=" icon-arrow-right13"></i></button>
                    </div>
                </div>
            </form>

            </div>
        </div>



    </div>

    </div>

    <!-- /media library -->
    </div>
    </div>

    </div>

    <!-- /content area -->

    </div>
    <!-- /main content -->
</x-app-layout>
<script type="text/javascript" src="{{ asset('assets/js/pages/form_multiselect.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/styling/uniform.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/notifications/pnotify.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/forms/selects/bootstrap_multiselect.js') }}"></script>


<script>
    $(document).ready(function() {
        $('#search-select').select2({
            ajax: {
                url: '{{ route('search_companies') }}', // URL for the AJAX request
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term // Search query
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
            placeholder: 'Search Companies by company name or Tantrade Service Registration Number',
            minimumInputLength: 0,
        });
    });
</script>
