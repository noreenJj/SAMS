@if ($holds->get($company->bookingID)->needsOtherOfficer ?? false)
    <small class="text-muted display-block">You put this on hold. Another officer must release it.</small>
@else
    @can('release-booking')
        <a data-toggle="modal" data-target="#release{{ $company->bookingID }}" class="btn btn-danger btn-xs">Release space</a>
    @endcan
@endif
