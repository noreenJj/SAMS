<style>
    .booth{
        font-size: 8px;
        padding: 0.5%;
        border: 1px solid black;
        color:black;
    }
    .booth:hover{
        color: black;
        cursor: pointer;
        background-color: white;
    }
    .mvl{
        margin-left:3%
    }
</style>
<a href="#"
    data-popup="popover-custom" title="{{ $stand->pavilionName }} ({{ $stand->boothNo }})"
    data-trigger="hover" data-placement="right"
    data-content="[ {{ $stand->category_name }} {{ number_format($stand->boothSize) }}M² , @1M² {{ number_format($stand->category_cost) }} {{ $stand->type_of_currency }} ]" class="booth"
    @php $i=0; @endphp
    @foreach($bookedBooths as $booked)   @if($booked->boothID==$stand->boothID || $stand->bookingStatus=='RESERVED') @php $i++; @endphp @endif @endforeach 
    
    @if ($i==0 && $stand->bookingStatus!='RESERVED')
        style="background-color:RGB(0, 255, 0)"
        @elseif ($i>0 || $stand->bookingStatus=='RESERVED')
        style="background-color:RGB(211, 211, 211);"
    @endif
    > 

    <label class="radio-inline radio-right"> <input
            name="spaceName[]" value="{{ $stand->boothID }}" type="checkbox"
            @php $i=0; @endphp
            @foreach ($bookedBooths as $booked)
        @if ($booked->boothID==$stand->boothID || $stand->bookingStatus=='RESERVED')
        @php $i++; @endphp
        
        @endif
        @endforeach
        class="styled" @if ($i!=0 || $stand->bookingStatus=='RESERVED')
        checked disabled
        @endif>
            <b>{{ $stand->boothNo }}</b>
    </label>
</a>