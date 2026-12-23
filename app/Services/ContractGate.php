<?php

namespace App\Services;

use App\Models\booking\booked_pavilions;
use Illuminate\Support\Facades\DB;

/**
 * When a company must have signed its contract.
 *
 * Paying for a booth does not require it: an exhibitor may still pull out.
 * Asking for badges, car stickers or extra services does, because that is
 * when they commit to taking part. Signed = exhibitor and witness, for the
 * current fair. This covers every exhibitor, also those with no booth record
 * (children's games, small traders, sponsors with open space): they sign once
 * they have paid for something, since signing needs a paid invoice.
 */
class ContractGate
{
    public static function currentEventId(): ?string
    {
        return DB::table('events')->where('event_status', 1)->value('event_id');
    }

    /** The company, if it takes part in the current fair (booth or paid invoice) and its contract is not complete; else null. */
    public function unsigned(?string $companyID)
    {
        $event = self::currentEventId();
        if (!$companyID || !$event || !config('contract.required_for_extras')) {
            return null;
        }
        // The model leaves out released booths.
        $hasBooth = booked_pavilions::where('companyID', $companyID)->where('exhibition_year', $event)->exists();
        $takesPart = $hasBooth || DB::table('advice_notes')->where('company_id', $companyID)->where('event', $event)
            ->whereNotIn('advice_note_status', ['CANCELED', 'CANCELLED', 'REJECTED'])->where('amount_paid', '>', 0)->exists();
        $company = $takesPart ? DB::table('companies')->where('companyID', $companyID)->first() : null;
        if (!$company) {
            return null;
        }
        $signers = DB::table('signed_contracts')->where('registration_id', $company->registrationID)
            ->where('event_id', $event)->distinct()->pluck('signer_type');

        return $signers->contains('exhibitor') && $signers->contains('witness') ? null : $company;
    }

    /** The companies this exhibitor manages that still have to sign. */
    public function unsignedFor($user)
    {
        return DB::table('company_admins')->where('adminId', $user->user_uuid)->pluck('companyId')
            ->push($user->myCompany)->filter()->unique()
            ->map(fn ($id) => $this->unsigned($id))->filter()->values();
    }
}
