<x-app-layout>
    <title>{{ env('APP_NAME') }} | Booking</title>
    <style>
        .zoom {
            padding: 2%;
            transition: transform .5s;
            font-size: 20px;
        }

        .zoom:hover {
            -ms-transform: scale(1.2);
            /* IE 9 */
            -webkit-transform: scale(1.2);
            /* Safari 3-8 */
            transform: scale(1.2);
        }
    </style>


    {{-- page header --}}
    <div class="page-header">
        <div class="page-header-content">
            @include('layouts.heading-elements')
        </div>

        <div class="breadcrumb-line breadcrumb-line-component">
            <ul class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class=" icon-home position-left"></i>Home</a></li>
                <li class="active">View space available for booking</li>
            </ul>
            <ul class="breadcrumb-elements">
                @include('layouts.help')
            </ul>
        </div>

    </div>
    {{--  <!-- /page header -->  --}}

    {{--  <!-- Content area -->  --}}
    <div class="content">
        <div class="panel panel-white">
            <div class="panel-heading">
                <h4 class="panel-title text-bold text-uppercase text-center ">
                    @php $key=0; @endphp
                    @foreach ($spaces as $category)
                        @php $key++; @endphp
                    @endforeach
                    @if ($key == 0)
                        <div class=" text-danger">{{ $category->category_name ?? 'No' }} SPACES REGISTERED UNDER THE
                            SELECTED CATEGORY</div>
                    @else
                        <div class=" text-muted">SPACES UNDER {{ $category->category_name }} CATEGORY <b>|</b>
                            KEY: <label class=" label bg-green">Available Spaces</label>
                            <label class=" label bg-slate">Booked Spaces</label>
                        </div>
                    @endif
                </h4>
            </div>

            <div class=" panel-body">
                <div class=" table-responsive">

                    <div class=" col-md-12 form-group">
                        <i class=" icon-info3 text-info"> You can see space from other categories buy clicking specific
                            category bellow.</i><br><br>
                        @foreach ($pavilionCategories as $category)
                            <a href="{{ route('event-booking-spaces.show', ['event_booking_space' => $category->category_id]) }}"
                                class=" btn btn-default text-primary">{{ $category->category_name }}</a>
                        @endforeach
                    </div>
                    @foreach ($spaces as $data)
                        {{-- Check for spaces with booths --}}
                        @php
                            $a = 0; // For booked booth of whole space
                        @endphp
                        @foreach ($bookedBooths as $booth)
                            @if ($booth->pavilionID == $data->pavilionID)
                                @php $a++; @endphp
                            @endif
                        @endforeach
                        {{-- End checking --}}

                        @php
                            $i = 0;
                        @endphp
                        @foreach ($bookedPavilions as $status)
                            @if ($status->pavilionID == $data->pavilionID)
                                @php $i++; @endphp
                            @endif
                        @endforeach
                        <a
                            href="@if ($i == 0 || AUth::user()->account_type == 1) {{ route('booking.show', ['booking' => $data->pavilionID]) }} @else # @endif">
                            <div class="col-md-3 form-group zoom">
                                <button
                                    class="btn btn-block btn-float btn-float-lg border-success text-uppercase text-bold 
                                    @if ($data->numberOfPartitions > 0)
                                       @if ($data->numberOfPartitions == $a)
                                       bg-slate
                                         @else
                                         bg-green
                                        @endif
                                     @else
                                      @if ($i == 0) bg-green @else bg-slate @endif
                                     @endif
                                    "
                                    href="#" style=" text-align:left" title="{{ $data->pavilionDescription }}"
                                    data-popup="tooltip-custom">
                                    <b>{{ $data->pavilionName }}</b><br>
                                    <small style=" font-size:80%">Space Size:
                                        {{ number_format($data->pavilion_size, 2) }} M<sup>2</sup></small><br>
                                    {{-- <small style=" font-size:80%">Cost per 1 M<sup>2</sup>: {{ number_format($data->cost_one_msq,2) }} {{ $data->type_of_currency }}</small><br> --}}

                                    @if ($data->numberOfPartitions > 0)
                                        @if ($data->numberOfPartitions == $a)
                                            <small style=" font-size:80%">Status: <b>BOOKED SPACE</b></small>
                                        @else
                                            <small style=" font-size:80%">Status: <b>BOOKED BY
                                                    {{ number_format(($a / $data->numberOfPartitions) * 100, 2) }}%</b></small>
                                        @endif
                                    @else
                                        @if ($i == 0)
                                            <small style=" font-size:80%">Status: <b>AVAILABLE SPACE</b></small>
                                        @else
                                            <small style=" font-size:80%">Status: <b>BOOKED SPACE</b></small>
                                        @endif
                                    @endif


                                </button>
                            </div>
                        </a>
                    @endforeach


                </div>
                @if ($key == 0)
                    <div class="alert alert-danger">
                        Join us at the SabaSaba event! There are currently no spaces registered under this category, so
                        this is your exclusive opportunity to shine. If this isn't the right fit, don't hesitate to try
                        other categories and find the perfect space for you!
                    </div>
                @endif
            </div>
            {{-- end booking logics --}}

        </div>
        <!-- /main content -->
    </div>
    </div>
</x-app-layout>
