<style>
    .innerLink {
        background-color: rgb(103, 202, 209);
    }

    .menuBtn:hover {
        background-color: rgb(103, 202, 209);
        color: black;
    }
</style>
@php
    $eventStart = optional($activeEvent)->event_start_date;
    $eventEnd = optional($activeEvent)->event_end_date;
    $eventYear = $eventStart ? date('Y', strtotime($eventStart)) : date('Y');
@endphp
<div class=" col-md-12">
    <div class=" row bg-primary-600" style="background-color:rgb(96, 97, 96);padding:1%">
        <div class=" col-md-10  text-bold text-uppercase ">
            EVENT STARTS FROM:
            <b style="text-right" class=" text-white ">
                @if ($eventStart && $eventEnd)
                    {{ date('d M, Y', strtotime($eventStart)) }} TO {{ date('M d, Y', strtotime($eventEnd)) }}
                @else
                    TO BE ANNOUNCED
                @endif
            </b>
        </div>
        <div class=" col-md-2">
            <div id="google_translate_element">
            </div>
        </div>
    </div>

    <div class=" row">
        <div class=" text-left col-xs-2"><img src="{{ asset('images/nembo.png') }}" height="60" width="70"
                class=" img-rounded"></div>
        <div class=" text-center col-xs-8">
            <b style="text-transform: uppercase;" class=" text-primary">
                <b style="font-size:3vmin;">TANZANIA TRADE DEVELOPMENT AUTHORITY</b><br>
                <b style="font-size:2vmin">Space Allocation Management System</b>
            </b>
        </div>
        <div class=" text-right col-xs-2"><img src="{{ asset('images/Logo.png') }}" height="60" width="70"
                class="img-rounded"></div>
    </div>

    <!-- Default navbar size -->
    <div class="navbar navbar-inverse  navbar-component row bg-primary" id="navbar-second">
        <div class="navbar-header ">
            <ul class="nav navbar-nav no-border visible-xs-block">
                <li class="  menuBtn"><a style="font-size: 2vmax"> <b>DITF - {{ $eventYear }}</b></a></li>
                <li class="  text-bold menuBtn"><a class="text-center collapsed" data-toggle="collapse"
                        data-target="#navbar-second-toggle"><i class="icon-menu7"></i></a></li>
            </ul>
        </div>

        <div class="navbar-collapse collapse text-bold " id="navbar-second-toggle">
            <ul class="nav navbar-nav">
                @include('layouts.Links')
            </ul>
        </div>
    </div>
    <!-- default navbar size -->
</div>
