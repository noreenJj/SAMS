@php
    $currentEvent = App\Models\settings\events::where('event_id', session('liveEvent'))->first(['event_name']);
@endphp

        <div class=" col-md-12 form-group table-header p-20" style="font-size:2vmin">
            <b id="h3" class=" text-primary">Space Allocation Management System (SAMS).</b><br>
            <li class=" icon-arrow-right13 text-justify"> Manage all exhibition business processes, including customer Registration,
                space and service booking, Entrance or Exit Permits, Badges Management Module, Ticket Issuing and Gate
                control.</li><br><br>
                <p class=" text-uppercase"><b><i class=" icon-calendar22 text-primary"></i> Current Event:</b>  <b class="text-warning">{{ $currentEvent->event_name ?? 'NULL' }}</b></p>
        </div>

