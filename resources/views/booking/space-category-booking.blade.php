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
                <li><a href="{{ route('booking.index') }}"><i class="icon-stack-check position-left"></i>BOOKING</a></li>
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


            <div class=" panel-body">


                <div class=" row">
                    
                    <div class=" col-md-12 table-header">
                        <h3 class=" text-uppercase text-center text-bold">
                            @foreach ($space_categories as $item)
                            @endforeach
                            {{ $event->event_name ?? '' }}, REGISTERED SPACE CATEGORIES.
                        </h3>
                    </div>
                </div>



                {{--  //end error messages  --}}
                <div class="category-content">
                    <div class="row row-condensed col-md-12">
                        @php
                            $i = 0;
                        @endphp
                        @foreach ($space_categories as $item)
                            {{-- Booking --}}
                            <div class="col-md-4 form-group zoom">
                                <a
                                    href="{{ route('event-booking-spaces.show', ['event_booking_space' => $item->category_id]) }}">
                                    <button type="submit"
                                        class="btn btn-block btn-float btn-float-lg  text-bold border-primary {{ $item->background_color }}">
                                        <i class="{{ $item->category_icon }}"></i> <span
                                            class=" text-uppercase">{{ $item->category_name }}</span>
                                        <hr>
                                        <div style="text-align: left; font-size:90%">
                                            <p class=" text-capitalize">{{ $item->category_descriptions }}</p>
                                        </div>
                                    </button>
                                </a>
                            </div>
                            {{-- /Booking --}}
                            @php
                                $i++;
                            @endphp
                        @endforeach

                        @if ($i == 0)
                            <div class=" alert alert-danger">
                                <h5>No space registered under this Event, or Space booking is not yet opened!</h5>
                            </div>
                        @endif
                    </div>
                </div>


            </div>
            {{-- end booking logics --}}

        </div>
        <!-- /main content -->
    </div>
    </div>
</x-app-layout>


<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/interactions.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/widgets.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/effects.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugins/extensions/mousewheel.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/core/libraries/jquery_ui/globalize/globalize.js') }}"></script>
<script type="text/javascript"
    src="{{ asset('assets/js/core/libraries/jquery_ui/globalize/cultures/globalize.culture.de-DE.js') }}"></script>
<script type="text/javascript"
    src="{{ asset('assets/js/core/libraries/jquery_ui/globalize/cultures/globalize.culture.ja-JP.js') }}"></script>

{{-- <script>
      var projects = [
        @foreach ($spaces as $data)
        {
         companyID:"{{ $data->pavilionID }}",
         label: "{{ $data->pavilionName }} - {{ $data->pavilion_size }} unit / Msq - {{ $data->category_name }}",
         desc: "<i>{{ $data->pavilionDescription }}</i>",
        },
        @endforeach
     ];
      // Initialize autocomplete
      $("#search-space").autocomplete({
         minLength: 0,
         source: projects,
         focus: function( event, ui ) {
             $("#search-space").val(ui.item.label);
             return false;
         },
         a: function( event, ui ) {
             $("#search-space").val(ui.item.label);
             return false;
         }
     })
     .autocomplete("instance")._renderItem = function(ul, item) {
         return $("<li class=' bg-teal-400'>").append('<a href="/booking/'+ item.companyID +'" class="btn border-white" style="text-align:left;">' +  "<span style='font-size:130%' class='text-uppercase text-bold'>"+ item.label+ '</span>' + '<span class="text-size-small"> <br>' + item.desc +'</span></li>' + '</a>').appendTo(ul);
     };
 </script> --}}
