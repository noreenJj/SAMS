<?php

namespace App\Http\Controllers\booking;

use App\Http\Controllers\Controller;
use App\Models\advice_note\advice_notes;
use App\Models\advice_note\particulars;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use App\Services\ExtraSpaceFee;
use App\Services\InvoiceSpace;
use App\Services\SpaceGuard;
use App\Models\Collections\Income;
use App\Models\companies;
use App\Models\settings\events;
use App\Models\space\booths;
use App\Models\space\pavilions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Traits\BillingTrait;
use Spatie\Permission\Models\Role;

class BookingTransferController extends Controller
{
    use BillingTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        try {
            if ($request->user()->cannot('transfer-booking')) {
                return back()->with('fail', config('Messages.401'));
            }
            // Only bookings of the current fair can be transferred (see store), so only its transfers are listed.
            $event = events::where('event_status', 1)->first(['event_id', 'event_name']);
            $transfers = booked_pavilions::leftJoin('advice_notes', 'booked_pavilions.advice_note_id', '=', 'advice_notes.advice_note_id')
                ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->leftJoin('booths', 'booked_pavilions.pavilionID', '=', 'booths.boothID')
                ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
                ->leftJoin('booths as old_booths', 'booked_pavilions.oldPavilionId', '=', 'old_booths.boothID')
                ->leftJoin('pavilions as old_pavilions', 'booked_pavilions.oldPavilionId', '=', 'old_pavilions.pavilionID')
                ->leftJoin('users', 'booked_pavilions.transferredBy', '=', 'users.user_uuid')
                ->where('oldPavilionId', '!=', null)
                ->where('booked_pavilions.exhibition_year', $event->event_id ?? null)
                ->get([
                    'booked_pavilions.bookingID', 'booked_pavilions.transferStatus', 'booked_pavilions.transferReasons',
                    'booked_pavilions.transferredBy', 'companies.companyName', 'users.first_name', 'users.last_name',
                    DB::raw('COALESCE(booths.boothNo, pavilions.pavilionName) as newSpace'),
                    DB::raw('COALESCE(old_booths.boothNo, old_pavilions.pavilionName) as oldSpace'),
                ]);
            $transfers->where('transferStatus', 'UNDER_REVIEW')->each(function ($item) {
                $item->extraNote = $this->extraChargeNote($item);
            });
            // Waiting decisions first, so the second officer does not have to search for them.
            $transfers = $transfers->sortBy(fn ($item) => $item->transferStatus === 'UNDER_REVIEW' ? 0 : 1)->values();

            $onHold = booked_pavilions::leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->leftJoin('booths', 'booked_pavilions.pavilionID', '=', 'booths.boothID')
                ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
                ->where('booked_pavilions.exhibition_year', $event->event_id ?? null)
                ->where('booked_pavilions.booking_status', booked_pavilions::ON_HOLD)
                ->get(['booked_pavilions.bookingID', 'booked_pavilions.booking_status', 'companies.companyName',
                    DB::raw('COALESCE(booths.boothNo, pavilions.pavilionName) as spaceName')]);
            $holds = $this->latestHolds($onHold->pluck('bookingID'));

            return view('booking.TransferList', compact('transfers', 'event', 'onHold', 'holds'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        try {
            if ($request->user()->cannot('transfer-booking')) {
                return back()->with('fail', config('Messages.401'));
            }
            $event = events::where('event_status', 1)->value('event_id');
            // Its own key: badges and catalogues also write companyID, which would preselect their company here.
            if ($request->companyName) {
                session(['transferCompanyID' => $request->companyName]);
            }

            $pavilions = booked_pavilions::withReleased()->leftJoin('advice_notes', 'booked_pavilions.advice_note_id', '=', 'advice_notes.advice_note_id')
                ->leftJoin('pavilions', 'booked_pavilions.pavilionID', '=', 'pavilions.pavilionID')
                ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->leftJoin('events', 'booked_pavilions.exhibition_year', '=', 'events.event_id')
                ->where('booked_pavilions.companyID', session('transferCompanyID'))
                ->where('booked_pavilions.exhibition_year', $event) // so we get to display only the current Sabasaba
                ->whereNotNull('pavilions.pavilionID')
                ->get([
                    'bookingID',
                    'booked_pavilions.pavilionID as spaceId',
                    'companyName',
                    'pavilions.pavilionName as spaceName',
                    'pavilions.pavilion_size as spaceSize',
                    'events.event_name',
                    'advice_notes.advice_note_id',
                    'total_amount',
                    'amount_paid',
                    'advice_notes.vat',
                    'currency',
                    'transferStatus',
                    'booked_pavilions.booking_status',
                ]);

            $booths = booked_pavilions::withReleased()->leftJoin('advice_notes', 'booked_pavilions.advice_note_id', '=', 'advice_notes.advice_note_id')
                ->leftJoin('booths', 'booked_pavilions.pavilionID', '=', 'booths.boothID')
                ->leftJoin('companies', 'booked_pavilions.companyID', '=', 'companies.companyID')
                ->leftJoin('events', 'booked_pavilions.exhibition_year', '=', 'events.event_id')
                ->where('booked_pavilions.companyID', session('transferCompanyID'))
                ->where('booked_pavilions.exhibition_year', $event)// so we get to display only the current Sabasaba
                ->whereNotNull('booths.boothID')
                ->get([
                    'bookingID',
                    'booths.boothID as spaceId',
                    'companyName',
                    'booths.boothNo as spaceName',
                    'booths.boothSize as spaceSize',
                    'events.event_name',
                    'advice_notes.advice_note_id',
                    'total_amount',
                    'amount_paid',
                    'advice_notes.vat',
                    'currency',
                    'transferStatus',
                    'booked_pavilions.booking_status',
                ]);
            $booking = $pavilions->merge($booths);
            $pavilions = pavilions::where('space_status', 'UNRESERVED')
                ->whereIn('pavilionID', booths::where('bookingStatus', 'UNRESERVED')->get('pavilionID'))->get([
                    'pavilionID',
                    'pavilionName',
                ]);
            $booths = booths::where('bookingStatus', 'UNRESERVED')
                ->where('pavilionID', session('pavilionId'))
                ->whereNotIn('boothID', booked_pavilions::where('exhibition_year', $event)->get(['pavilionID']))
                ->orderBy('boothNo', 'ASC')
                ->get([
                    'boothID',
                    'boothNo',
                ]);

            $holds = $this->latestHolds($booking->where('booking_status', booked_pavilions::ON_HOLD)->pluck('bookingID'));
            $booking->each(function ($row) {
                $price = $this->spacePrice($row->spaceId);
                $row->currency = $price['currency'] ?? null;
                $row->covered = $price ? $this->coveredFee($row->bookingID, $row->spaceId) : null;
                // An extra invoice was cancelled while the exhibitor stayed in the dearer space.
                $row->unbilled = $price && ExtraSpaceFee::hasCancelled($row->bookingID) ? max(round($price['amount'] - $row->covered, 2), 0) : 0;
            });
            $extraInvoices = ExtraSpaceFee::invoices($booking->pluck('bookingID'));
            $spaces = $this->availableSpaces($event);

            $selected = companies::where('companyID', session('transferCompanyID'))->first(['companyID', 'companyName', 'registrationID']);

            return view('booking.CreateTransfer', compact('booking', 'spaces', 'holds', 'selected', 'extraInvoices'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500') . $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            if ($request->user()->cannot('transfer-booking')) {
                return back()->with('fail', config('Messages.401'));
            }
            $validator = Validator::make($request->all(), [
                'bookingId' => 'required',
                'newBoothId' => 'required',
                'transferReasons' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('fail', $validator->errors()->first());
            }
            DB::transaction(function () use ($request) {
                // Lock the destination first, so two bookings or transfers cannot take the same space.
                SpaceGuard::lock([$request->newBoothId]);
                $booking = booked_pavilions::withReleased()->lockForUpdate()->findOrFail($request->bookingId);

                if ($booking->booking_status !== booked_pavilions::ACTIVE) {
                    throw new \DomainException('Only an active booking can be transferred.');
                }
                if ($booking->transferStatus === 'UNDER_REVIEW') {
                    throw new \DomainException('This booking already has a transfer under review.');
                }
                if ($booking->exhibition_year !== events::where('event_status', 1)->value('event_id')) {
                    throw new \DomainException('Only bookings for the current event can be transferred.');
                }

                if (! $this->availableSpaces($booking->exhibition_year)->firstWhere('id', $request->newBoothId)
                    || SpaceGuard::taken([$request->newBoothId], $booking->exhibition_year, $booking->bookingID)) {
                    throw new \DomainException('That space is no longer available. Please select another.');
                }

                $from = $booking->pavilionID;
                $this->guardComparablePrices($from, $request->newBoothId);
                $this->guardBillable($booking, $this->spacePrice($request->newBoothId)['amount'] - $this->coveredFee($booking->bookingID, $from), $from);
                $booking->update([
                    'oldPavilionId' => $from,
                    'transferStatus' => 'UNDER_REVIEW',
                    'pavilionID' => $request->newBoothId,
                    'transferredBy' => Auth::user()->user_uuid,
                    'transferApprovedBy' => null,
                    'transferReasons' => $request->transferReasons,
                ]);
                $this->setWholeSpaceFlags($from, $request->newBoothId);
                $this->recordMove($booking, 'TRANSFER_REQUESTED', $request->transferReasons, $from, $request->newBoothId);
            });
            return back()->with('success', config('Messages.200'));
        } catch (\DomainException $e) {
            return back()->with('fail', $e->getMessage());
        } catch (\Throwable $th) {
            report($th);

            return back()->with('fail', config('Messages.500'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $booths = booths::where('pavilionID', '0')->get(); // default No Booths;

        if ($request->pavilionId) {
            $booths = booths::orderBy('boothNo', 'ASC')
                ->leftJoin('booked_pavilions', 'booths.boothID', '=', 'booked_pavilions.pavilionID')
                ->where('booths.pavilionID', $request->pavilionId)
                ->where('advice_note_id', null)->get();
        }
        $booked_pavilions = booths::leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->leftJoin('booked_pavilions', 'booths.boothID', '=', 'booked_pavilions.pavilionID')
            ->where('advice_note_id', $id)
            ->leftJoin('users', 'booked_pavilions.transferredBy', '=', 'users.user_uuid')
            ->get();

        $oldPavilions = booths::leftJoin('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->leftJoin('booked_pavilions', 'booths.boothID', '=', 'booked_pavilions.oldPavilionId')
            ->where('advice_note_id', $id)->get();
        session(['adviceNote' => $id]);
        $pavilions = pavilions::where('bookingStatus', 'UNRESERVED')->get();
        return view('booking.bookingTransfer', compact('booked_pavilions', 'booths', 'pavilions', 'oldPavilions',));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            if ($request->user()->cannot('approve-transfer')) {
                return back()->with('fail', config('Messages.401'));
            }
            if (! in_array($request->transferStatus, ['APPROVED', 'REJECTED'], true)) {
                return back()->with('fail', 'Please select a decision.');
            }

            $message = config('Messages.200');

            $original = booked_pavilions::withReleased()->where('bookingID', $id)->value('oldPavilionId');
            DB::transaction(function () use ($request, $id, $original, &$message) {
                SpaceGuard::lock(array_filter([$original]));
                $booking = booked_pavilions::withReleased()->lockForUpdate()->findOrFail($id);

                if ($booking->transferStatus !== 'UNDER_REVIEW' || $booking->booking_status !== booked_pavilions::ACTIVE) {
                    throw new \DomainException('This transfer is no longer under review.');
                }
                if ($booking->transferredBy === Auth::user()->user_uuid && ! config('global.ALLOW_SAME_OFFICER_RELEASE')) {
                    throw new \DomainException('A different officer must decide this transfer.');
                }

                $from = $booking->oldPavilionId;
                $to = $booking->pavilionID;

                if ($request->transferStatus === 'APPROVED') {
                    $booking->update(['transferStatus' => 'APPROVED', 'transferApprovedBy' => Auth::user()->user_uuid]);
                    // Older transfers flagged the booth they left as RESERVED until approval.
                    booths::where('boothID', $from)->where('bookingStatus', 'RESERVED')->update(['bookingStatus' => 'UNRESERVED']);
                    $message = $this->approveCharge($booking, $from, $to);
                    InvoiceSpace::move($booking->advice_note_id, $from, $to);

                    return;
                }

                if (SpaceGuard::taken([$from], $booking->exhibition_year, $booking->bookingID)) {
                    throw new \DomainException('The original space has been booked by another client, so this transfer cannot be rejected.');
                }

                $booking->update([
                    'pavilionID' => $from,
                    'oldPavilionId' => null,
                    'transferStatus' => 'UNTRANSFERED',
                    'transferredBy' => null,
                    'transferApprovedBy' => null,
                    'transferReasons' => null,
                ]);
                $this->setWholeSpaceFlags($to, $from);
                $this->recordMove($booking, 'TRANSFER_REJECTED', 'Transfer rejected', $to, $from);
            });

            return back()->with('success', $message);
        } catch (\DomainException $e) {
            return back()->with('fail', $e->getMessage());
        } catch (\Throwable $th) {
            report($th);

            return back()->with('fail', config('Messages.500'));
        }
    }

    /** The hold each booking is under now, with the officer's name, keyed by booking. */
    private function latestHolds($bookingIds)
    {
        return BookingMovement::leftJoin('users', 'booking_movements.done_by', '=', 'users.user_uuid')
            ->whereIn('booking_id', $bookingIds)
            ->where('action', 'ON_HOLD')
            ->orderBy('booking_movements.created_at')
            ->get(['booking_movements.*', 'users.first_name', 'users.last_name'])
            ->keyBy('booking_id')
            ->each(function ($hold) {
                // Same rule as BookingSuspensionController: whoever held the space cannot also release it.
                $hold->needsOtherOfficer = $hold->done_by === Auth::user()->user_uuid && ! config('global.ALLOW_SAME_OFFICER_RELEASE');
            });
    }

    /**
     * Spaces a booking can move to, whole spaces and booths alike: not booked for this event
     * and not removed from the layout. Reserved spaces are included and labelled, because SAC
     * holds some of them for moves. Whether a space is booked comes from the bookings, not the flag.
     */
    private function availableSpaces(?string $eventId)
    {
        $taken = booked_pavilions::where('exhibition_year', $eventId)->pluck('pavilionID');

        $booths = booths::query()
            ->join('pavilions', 'booths.pavilionID', '=', 'pavilions.pavilionID')
            ->join('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->where('space_categories.category_event', $eventId)
            ->whereIn('pavilions.space_status', ['UNRESERVED', 'RESERVED'])
            ->whereNotNull('booths.bookingStatus')
            ->where('booths.bookingStatus', '!=', 'SUNSPENDED')
            ->whereNotIn('booths.boothID', $taken)
            ->toBase()
            ->get(['booths.boothID as id', 'booths.boothNo as label', 'booths.boothSize as size', 'pavilions.pavilionName as pavilion',
                'pavilions.space_status', 'space_categories.category_name as category',
                'booth_categories.category_cost as rate', 'booth_categories.type_of_currency as currency']);

        $whole = pavilions::query()
            ->join('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
            ->where('space_categories.category_event', $eventId)
            ->whereIn('pavilions.space_status', ['UNRESERVED', 'RESERVED'])
            ->whereNotIn('pavilions.pavilionID', $taken)
            ->whereNotIn('pavilions.pavilionID', booths::where(function ($query) {
                $query->whereNull('bookingStatus')->orWhere('bookingStatus', '!=', 'SUNSPENDED');
            })->select('pavilionID'))
            ->toBase()
            ->get(['pavilions.pavilionID as id', 'pavilions.pavilionName as label', 'pavilions.pavilion_size as size',
                DB::raw('NULL as pavilion'), 'pavilions.space_status', 'space_categories.category_name as category',
                'space_categories.cost_one_msq as rate', 'space_categories.type_of_currency as currency']);

        return $booths->merge($whole)->each(function ($space) {
            $space->price = round((float) $space->size * (float) $space->rate, 2);
        })->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    /** List price of a booth or whole space: its size times its rate. Null when no price is set. */
    private function spacePrice(?string $spaceId): ?array
    {
        $space = booths::leftJoin('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
            ->where('booths.boothID', $spaceId)
            ->first(['booths.boothNo as label', 'booths.boothSize as size', 'booth_categories.category_cost as rate', 'booth_categories.type_of_currency as currency'])
            ?: pavilions::leftJoin('space_categories', 'pavilions.pavilionCategory', '=', 'space_categories.category_id')
                ->where('pavilions.pavilionID', $spaceId)
                ->first(['pavilions.pavilionName as label', 'pavilions.pavilion_size as size', 'space_categories.cost_one_msq as rate', 'space_categories.type_of_currency as currency']);

        $amount = $space ? round((float) $space->size * (float) $space->rate, 2) : 0;

        return $amount > 0 ? ['amount' => $amount, 'currency' => $space->currency, 'label' => $space->label, 'size' => (float) $space->size] : null;
    }

    /** The space price this booking has been billed for, so a client is never billed twice for the same value. */
    private function coveredFee(string $bookingId, ?string $currentSpace): float
    {
        return (float) ($this->billedFee($bookingId, $currentSpace) ?? $this->spacePrice($currentSpace)['amount'] ?? 0);
    }

    /** From the invoices, never from today's rate, which may have changed since. Null when no invoice tells. */
    private function billedFee(string $bookingId, ?string $currentSpace): ?float
    {
        $booking = booked_pavilions::withReleased()->find($bookingId);
        $price = $this->spacePrice($currentSpace);

        return ExtraSpaceFee::billed($bookingId)
            ?? ($booking && $price ? ExtraSpaceFee::onOriginalInvoice($booking, $currentSpace, $price['size'], $price['currency']) : null);
    }

    /** International spaces are priced in USD and local ones in TZS, and an exhibitor stays on their own side. */
    private function guardSameSide(?string $from, ?string $to): void
    {
        $current = $this->spacePrice($from)['currency'] ?? null;
        $new = $this->spacePrice($to)['currency'] ?? null;

        if ($current && $new && $current !== $new) {
            $side = fn ($currency) => $currency === 'TZS' ? 'a local' : 'an international';
            throw new \DomainException(ucfirst($side($current))." space ({$current}) cannot be transferred to {$side($new)} space ({$new}).");
        }
    }

    private function guardComparablePrices(string $from, string $to): void
    {
        if (! $this->spacePrice($from) || ! $this->spacePrice($to)) {
            throw new \DomainException('This move needs a price on both spaces. Please set it in Space Settings first.');
        }
        $this->guardSameSide($from, $to);
    }

    /** The extra invoice follows the original one (VAT), so a booking without an invoice cannot move to a dearer space. */
    private function guardBillable(booked_pavilions $booking, float $extra, ?string $from): void
    {
        if (round($extra, 2) < 0.01) {
            return;
        }
        $status = advice_notes::where('advice_note_id', $booking->advice_note_id)->value('advice_note_status');
        if (in_array($status, ExtraSpaceFee::DEAD, true)) {
            throw new \DomainException("The invoice of this booking ({$booking->advice_note_id}) is {$status}, so billing only the difference would undercharge. Have the booking invoiced again first.");
        }
        if (! advice_notes::where('advice_note_id', $booking->advice_note_id)->exists()) {
            throw new \DomainException('This booking has no invoice, so the extra cost of a dearer space cannot be billed. Choose a space that does not cost more, or have its invoice created first.');
        }
        if ($this->billedFee($booking->bookingID, $from) === null) {
            throw new \DomainException("Invoice {$booking->advice_note_id} does not show what this space was billed, so the difference cannot be worked out. Ask the accountant to check its Space Fee line first.");
        }
    }

    /** A move requested before extra billing existed has no TRANSFER_REQUESTED record, and is not charged. */
    private function isChargeable(string $bookingId, ?string $to): bool
    {
        return BookingMovement::where('booking_id', $bookingId)->where('action', 'TRANSFER_REQUESTED')->where('to_space', $to)->exists();
    }

    /** What the reviewing officer sees before deciding. */
    private function extraChargeNote($item): string
    {
        $booking = booked_pavilions::find($item->bookingID);
        if (! $booking || ! $this->isChargeable($booking->bookingID, $booking->pavilionID)) {
            return 'Requested before extra billing started, so approving creates no invoice.';
        }

        $new = $this->spacePrice($booking->pavilionID);
        $extra = $new ? round($new['amount'] - $this->coveredFee($booking->bookingID, $booking->oldPavilionId), 2) : 0;

        return $extra >= 0.01
            ? 'Approving creates an invoice for '.$new['currency'].' '.number_format($extra, 2).' plus VAT.'
            : 'The new space does not cost more, so no invoice is created. TanTrade keeps any difference.';
    }

    /** Dearer space: invoice only the difference. Cheaper space: nothing is billed and TanTrade keeps the difference. */
    private function approveCharge(booked_pavilions $booking, ?string $from, ?string $to): string
    {
        $this->guardSameSide($from, $to);
        if (! $this->isChargeable($booking->bookingID, $to)) {
            $this->recordMove($booking, 'TRANSFER_APPROVED', 'Transfer approved', $from, $to);

            return 'Transfer approved. It was requested before extra billing started, so no invoice was created.';
        }

        $this->guardComparablePrices($from, $to);
        $new = $this->spacePrice($to);
        $covered = $this->coveredFee($booking->bookingID, $from);
        $extra = round($new['amount'] - $covered, 2);
        $this->guardBillable($booking, $extra, $from);
        $invoiceId = $extra >= 0.01 ? $this->createExtraInvoice($booking, $extra, $new['currency'], $from, $new['label']) : null;

        $this->recordMove($booking, 'TRANSFER_APPROVED', 'Transfer approved', $from, $to, [
            'space_fee_covered' => max($covered, $new['amount']),
            'currency' => $new['currency'],
            'extra_amount' => $invoiceId ? $extra : 0,
            'extra_invoice_id' => $invoiceId,
        ]);

        return $invoiceId
            ? "Transfer approved. Invoice {$invoiceId} was created for {$new['currency']} ".number_format($extra, 2).' plus VAT. It is NOT paid yet, and now needs the accountant\'s approval.'
            : 'Transfer approved. The new space does not cost more, so no invoice was created.';
    }

    /** A separate invoice in the normal review queue; the amounts on the original invoice never change. */
    private function createExtraInvoice(booked_pavilions $booking, float $extra, string $currency, ?string $from, string $toLabel): string
    {
        $original = advice_notes::find($booking->advice_note_id);
        $fromLabel = $this->spacePrice($from)['label'] ?? '';

        do {
            $id = 'INV-'.random_int(5000, 9999).'-'.random_int(1000, 4999).'-00'.date('y');
        } while (advice_notes::where('advice_note_id', $id)->exists());

        advice_notes::create([
            'advice_note_id' => $id,
            'user_id' => Auth::user()->user_uuid,
            'company_id' => $booking->companyID,
            'advice_note_status' => 'UNDER_REVIEW',
            'event' => $booking->exhibition_year,
            'advice_note_deadline' => now()->addDays(config('global.INVOICE_DUE_DAYS'))->toDateString(),
            'vat' => $original->vat,
            'change_currency' => $currency,
            'advice_note_description' => "Space fee difference: transfer from {$fromLabel} to {$toLabel}. Original invoice {$booking->advice_note_id}.",
        ]);

        particulars::create([
            'particular_id' => (string) Str::uuid(),
            'advice_note_id' => $id,
            'particular_name' => 'Space Fee',
            'particular_quantity' => 1,
            'cost_for_one_particular' => $extra,
            'type_of_currency' => $currency,
            'particular_description' => "Difference: {$fromLabel} to {$toLabel}",
            'particular_category' => 'Space Transfer',
            'particular_type' => 'Space Fee',
            'contain_vat' => $original->vat,
            'gfs_code' => Income::where('is_space_fee', 1)->value('gfs_code'),
        ]);

        $this->CreateBill($id);

        return $id;
    }

    /** Whole spaces carry a 1/0 flag on pavilions. For a booth id this matches no pavilion and does nothing. */
    private function setWholeSpaceFlags(string $vacated, string $occupied): void
    {
        pavilions::where('pavilionID', $vacated)->update(['bookingStatus' => 0]);
        pavilions::where('pavilionID', $occupied)->update(['bookingStatus' => 1]);
    }

    /** The amounts on the original invoice never change; only the space named on it follows an approved transfer. */
    private function recordMove(booked_pavilions $booking, string $action, string $reason, ?string $from, ?string $to, array $charge = []): void
    {
        BookingMovement::create($charge + [
            'movement_id' => (string) Str::uuid(),
            'booking_id' => $booking->bookingID,
            'action' => $action,
            'from_status' => $booking->booking_status,
            'to_status' => $booking->booking_status,
            'from_space' => $from,
            'to_space' => $to,
            'reason' => $reason,
            'done_by' => Auth::user()->user_uuid,
        ]);
    }
}
