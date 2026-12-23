{{-- $unsigned: companies that must still sign (App\Services\ContractGate) --}}
@foreach ($unsigned as $c)
    <div class="alert alert-warning">
        @if (Auth::user()->account_type == 1)
            <b>{{ $c->companyName }}</b> has not completed its exhibition contract. You can continue, but please remind them to sign.
        @else
            <b>{{ $c->companyName }}</b> must sign the exhibition contract (exhibitor and witness) before requesting badges, car stickers or extra services.
        @endif
        @if ($c->registrationID && (Auth::user()->account_type != 1 || in_array((int) Auth::user()->role, [20, 21, 34], true)))
            <a href="{{ route('contract.signing', ['registrationID' => $c->registrationID]) }}" class="btn btn-primary btn-sm">
                {{ Auth::user()->account_type == 1 ? 'View contract' : 'Sign contract' }}</a>
        @endif
    </div>
@endforeach
