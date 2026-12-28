@php
    $eventStart = optional($activeEvent)->event_start_date;
    $eventEnd = optional($activeEvent)->event_end_date;
@endphp
<p style="font-size: 3vmin" class=" text-primary text-center">
    @if ($eventStart && $eventEnd)
        The Exhibition starts from {{ date('jS F, Y', strtotime($eventStart)) }} to
        {{ date('jS F, Y', strtotime($eventEnd)) }}.
    @else
        Exhibition dates will be announced soon.
    @endif
</p>
