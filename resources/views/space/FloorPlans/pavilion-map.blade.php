@php
    $mapPavilionName = strtoupper($pavilionName ?? '');
@endphp
@if ($mapPavilionName == 'KARUME HALL')
    @include('space.FloorPlans.KarumeHall')
@elseif ($mapPavilionName == 'MANYARA PAVILION' || $mapPavilionName == 'MIKUMI PAVILION')
    @include('space.FloorPlans.40StandPavilions')
@elseif ($mapPavilionName == 'KILIMANJARO HALL')
    @include('space.FloorPlans.KilimanjaroHall')
@elseif ($mapPavilionName == 'KIJIJI CHA WIZARA YA UTAMADUNI SANAA NA MICHEZO')
    @include('space.FloorPlans.117Booth')
@else
    @include('space.FloorPlans.FourTierFloorMap')
@endif
