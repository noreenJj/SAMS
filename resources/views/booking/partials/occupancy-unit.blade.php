@php
    $paymentLabels = ['paid' => 'Paid', 'partial' => 'Part paid', 'unpaid' => 'Unpaid', 'none' => 'No invoice yet'];
@endphp
<article class="occ-unit" data-state="{{ $unit['state'] }}" data-due="{{ $unit['due'] ? 1 : 0 }}" data-search="{{ $unit['search'] }}">
    <div class="occ-unit__top">
        <span class="occ-unit__no">{{ $unit['label'] }}</span>
        @if ($unit['size'])
            <span class="occ-unit__size">{{ $unit['size'] }} m&sup2;</span>
        @endif
    </div>

    @forelse ($unit['occupants'] as $who)
        <div class="occ-who">
            @if ($who->registrationID)
                <a class="occ-who__name" href="{{ route('company_profile', ['companyId' => $who->registrationID]) }}">{{ $who->companyName }}</a>
            @else
                <span class="occ-who__name">{{ $who->companyName }}</span>
            @endif
            <span class="occ-who__meta">{{ $who->registrationID }}@if ($who->companyPhone) &middot; {{ $who->companyPhone }}@endif</span>
            <div class="occ-who__money">
                <span class="occ-pill {{ $who->payment }}">{{ $paymentLabels[$who->payment] }}</span>
                @if (in_array($who->payment, ['partial', 'unpaid'], true))
                    <span>{{ number_format($who->balance, 2) }} {{ $who->currency }} due</span>
                @endif
            </div>
            @if ($who->advice_note_id)
                <a class="occ-who__meta" href="{{ route('adviceNotes.show', ['adviceNote' => $who->advice_note_id]) }}">{{ $who->advice_note_id }}</a>
            @endif
            @foreach ($who->extras as $extra)
                <a class="occ-who__meta" href="{{ route('adviceNotes.show', ['adviceNote' => $extra->advice_note_id]) }}">Transfer: {{ $extra->advice_note_id }}</a>
            @endforeach
            @if ($who->booking_status === 'ON_HOLD')
                <span class="occ-note"><span class="occ-pill warn">On hold</span></span>
            @endif
            @if ($who->transferStatus === 'UNDER_REVIEW')
                <span class="occ-note"><span class="occ-pill move">Transfer under review</span>@if ($who->movedFrom) from {{ $who->movedFrom }}@endif</span>
            @elseif ($who->movedFrom)
                <span class="occ-note">Moved from {{ $who->movedFrom }}</span>
            @endif
        </div>
    @empty
        <div class="occ-state">{{ $unit['state'] === 'free' ? 'Free' : 'Not open for booking' }}</div>
        @if ($unit['state'] === 'closed')
            <span class="occ-note">{{ $unit['location'] }}</span>
        @endif
        @if ($unit['state'] === 'free' && $unit['allowed'])
            <span class="occ-note occ-note--clamp" title="{{ $unit['allowed'] }}">For: {{ $unit['allowed'] }}</span>
        @endif
    @endforelse

    @if ($unit['occupants']->count() > 1)
        <span class="occ-note"><span class="occ-pill warn">Double-booked</span></span>
    @endif
</article>
