<?php

namespace Tests\Feature;

use App\Models\advice_note\advice_notes;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use App\Models\settings\events;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Runs against a copy of real data and rolls back. Never add RefreshDatabase here: the
 * core tables have no migrations, so it would destroy the copy and could not rebuild it.
 */
class BookingSuspensionTest extends TestCase
{
    use DatabaseTransactions;

    private $booking;
    private $first;
    private $second;
    private $customer;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();

        $event = events::where('event_status', 1)->value('event_id');
        // A priced TZS booth, so transfers can be compared with other spaces.
        $this->booking = $event ? booked_pavilions::where('exhibition_year', $event)->whereNotNull('advice_note_id')
            ->whereIn('pavilionID', DB::table('booths')->join('booth_categories', 'booths.booth_category', '=', 'booth_categories.booth_category_id')
                ->where('booth_categories.type_of_currency', 'TZS')->where('booth_categories.category_cost', '>', 0)->where('booths.boothSize', '>', 0)->pluck('boothID'))
            ->first() : null;
        $officers = User::role('SAC Officer')->limit(2)->get();

        if (! $this->booking || $officers->count() < 2) {
            $this->markTestSkipped('Needs a copy of live data with a current booking and two SAC Officers.');
        }

        [$this->first, $this->second] = $officers;
        $this->customer = User::role('Customer')->first();
        (new \Database\Seeders\BookingSuspensionSeeder)->run();
    }

    private function hold($user = null, $booking = null, array $overrides = [])
    {
        return $this->as($user ?: $this->first)->post(route('booking.hold', ['bookingId' => ($booking ?: $this->booking)->bookingID]), $overrides + [
            'reason_type' => 'RULE_BREACH',
            'reference' => 'SAC/TEST/001',
            'reason' => 'Test',
            'document' => UploadedFile::fake()->create('letter.pdf', 10, 'application/pdf'),
        ]);
    }

    /** AuthenticateSession logs out a session that changes user, so each officer needs their own. */
    private function as($user)
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    private function release($user = null)
    {
        return $this->as($user ?: $this->second)->post(route('booking.release', ['bookingId' => $this->booking->bookingID]), ['reason' => 'Test']);
    }

    private function status()
    {
        return booked_pavilions::withReleased()->find($this->booking->bookingID)->booking_status;
    }

    private function spaceIsTaken()
    {
        return booked_pavilions::where('pavilionID', $this->booking->pavilionID)
            ->where('exhibition_year', $this->booking->exhibition_year)->exists();
    }

    public function test_held_space_stays_taken_and_released_space_becomes_free()
    {
        $invoice = advice_notes::find($this->booking->advice_note_id)->only(['total_amount', 'amount_paid', 'balance', 'advice_note_status']);

        $this->hold()->assertSessionHas('success');
        $this->assertSame('ON_HOLD', $this->status());
        $this->assertTrue($this->spaceIsTaken());

        $this->release()->assertSessionHas('success');
        $this->assertSame('RELEASED', $this->status());
        $this->assertFalse($this->spaceIsTaken());

        $this->assertSame($invoice, advice_notes::find($this->booking->advice_note_id)->only(array_keys($invoice)));
        $this->assertSame(['ON_HOLD', 'RELEASED'], BookingMovement::where('booking_id', $this->booking->bookingID)->orderBy('created_at')->orderBy('to_status')->pluck('action')->all());
        Storage::assertExists(BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'ON_HOLD')->value('document_path'));
    }

    public function test_reinstate_returns_the_booking_to_active()
    {
        $this->hold();
        $this->actingAs($this->first)->post(route('booking.reinstate', ['bookingId' => $this->booking->bookingID]), ['reason' => 'Test'])->assertSessionHas('success');

        $this->assertSame('ACTIVE', $this->status());
    }

    public function test_the_officer_who_held_cannot_release()
    {
        $this->hold();
        $this->release($this->first)->assertSessionHas('fail', 'A different officer must release this space.');

        $this->assertSame('ON_HOLD', $this->status());
    }

    public function test_release_requires_a_hold_first()
    {
        $this->release()->assertSessionHas('fail', 'This booking is ACTIVE, expected ON_HOLD.');
    }

    public function test_hold_requires_a_document_and_reference()
    {
        $this->hold(null, null, ['document' => null])->assertSessionHas('fail');
        $this->hold(null, null, ['reference' => ''])->assertSessionHas('fail');

        $this->assertSame('ACTIVE', $this->status());
    }

    public function test_a_reference_cannot_be_used_for_another_company()
    {
        $this->hold();
        $other = booked_pavilions::where('exhibition_year', $this->booking->exhibition_year)
            ->whereNotNull('advice_note_id')->where('companyID', '!=', $this->booking->companyID)->first();

        $this->hold(null, $other)->assertSessionHas('fail', 'This reference has already been used.');
    }

    public function test_a_past_event_booking_cannot_be_changed()
    {
        $past = booked_pavilions::where('exhibition_year', '!=', $this->booking->exhibition_year)->whereNotNull('advice_note_id')->first();

        $this->hold(null, $past)->assertSessionHas('fail', 'Only bookings for the current event can be changed.');
    }

    public function test_a_customer_cannot_hold_or_open_the_document()
    {
        $this->hold($this->customer)->assertSessionHas('fail', config('Messages.401'));
        $this->assertSame('ACTIVE', $this->status());

        $this->hold();
        $movement = BookingMovement::where('booking_id', $this->booking->bookingID)->first();

        $this->as($this->customer)->get(route('booking.hold_document', ['movementId' => $movement->movement_id]))
            ->assertSessionHas('fail', config('Messages.401'));
        $this->as($this->first)->get(route('booking.hold_document', ['movementId' => $movement->movement_id]))->assertOk();
    }

    public function test_another_client_can_book_the_space_only_after_it_is_released()
    {
        $event = $this->booking->exhibition_year;
        DB::table('default_settings')->update(['applicationStatus' => 'OPENED_FOR_ALL']);

        // A whole space that allows a sector, and an active company in that sector with no booking this event.
        $row = DB::table('booked_pavilions as b')
            ->join('pavilions as p', 'p.pavilionID', '=', 'b.pavilionID')
            ->join('area_distributions as d', 'd.spaceId', '=', 'p.pavilionID')
            ->join('companies as c', function ($join) {
                $join->on('c.companySector', '=', 'd.participants')->where('c.status', 1);
            })
            ->where('b.exhibition_year', $event)
            ->whereNotNull('b.advice_note_id')
            ->where('p.whoCanBook', 'ANY')
            ->whereNotIn('c.companyID', DB::table('booked_pavilions')->where('exhibition_year', $event)->pluck('companyID'))
            ->first(['b.bookingID', 'b.pavilionID', 'c.companyID']);

        if (! $row) {
            $this->markTestSkipped('No space and company fit this scenario.');
        }
        $this->booking = booked_pavilions::find($row->bookingID);

        $book = function () use ($row, $event) {
            return $this->as($this->first)->withSession(['liveEvent' => $event])
                ->post(route('booking.store'), ['company_name' => $row->companyID, 'spaceName' => [$row->pavilionID]]);
        };
        $taken = 'This space has been booked by other customer while you was processing your booking, please select other space.';

        $book()->assertSessionHas('fail', $taken);
        $this->hold();
        $book()->assertSessionHas('fail', $taken);
        $this->release()->assertSessionHas('success');
        $book()->assertSessionHas('success');

        $this->assertSame(1, booked_pavilions::where('pavilionID', $row->pavilionID)->where('exhibition_year', $event)->where('companyID', $row->companyID)->count());
        $this->assertSame('RELEASED', $this->status());
    }

    public function test_only_active_bookings_can_be_transferred()
    {
        $this->hold();
        $this->actingAs($this->first)->post(route('booking_transfer.store'), [
            'bookingId' => $this->booking->bookingID, 'newBoothId' => 'x', 'transferReasons' => 'Test',
        ])->assertSessionHas('fail', 'Only an active booking can be transferred.');
    }

    public function test_the_transfer_screen_shows_the_right_actions()
    {
        $url = route('booking_transfer.create', ['companyName' => $this->booking->companyID]);
        $session = ['liveEvent' => $this->booking->exhibition_year];

        $this->actingAs($this->first)->withSession($session)->get($url)->assertOk()->assertSee('Put on hold')
            ->assertSee(BookingMovement::REASON_NOTES[BookingMovement::NEXT_SEASON]);
        $this->hold();
        $this->as($this->second)->withSession($session)->get($url)->assertOk()->assertSee('Release space')->assertSee('SAC/TEST/001');
        $this->release();
        $this->as($this->second)->withSession($session)->get($url)->assertOk()->assertSee('Released');
    }

    private function controllerCall(string $method, ...$arguments)
    {
        $method = new \ReflectionMethod(\App\Http\Controllers\booking\BookingTransferController::class, $method);
        $method->setAccessible(true);

        return $method->invoke(app(\App\Http\Controllers\booking\BookingTransferController::class), ...$arguments);
    }

    private function price($spaceId)
    {
        return $this->controllerCall('spacePrice', $spaceId)['amount'];
    }

    /** A free, priced, same-currency space; optionally a whole space, or dearer or cheaper than a price. */
    private function freeSpace(bool $wholeSpace = false, ?float $above = null, ?float $below = null)
    {
        $space = $this->controllerCall('availableSpaces', $this->booking->exhibition_year)
            ->where('currency', 'TZS')->where('space_status', 'UNRESERVED')->where('price', '>', 0)
            ->filter(function ($space) use ($wholeSpace, $above, $below) {
                return ($space->pavilion === null) === $wholeSpace
                    && ($above === null || $space->price > $above)
                    && ($below === null || $space->price < $below);
            })->first();

        if (! $space) {
            $this->markTestSkipped('No free space fits this scenario.');
        }

        return $space->id;
    }

    private function transfer($to, $user = null)
    {
        return $this->as($user ?: $this->first)->post(route('booking_transfer.store'), [
            'bookingId' => $this->booking->bookingID, 'newBoothId' => $to, 'transferReasons' => 'Test move',
        ]);
    }

    private function decide($decision, $user = null)
    {
        return $this->as($user ?: $this->second)->put(route('booking_transfer.update', ['booking_transfer' => $this->booking->bookingID]), ['transferStatus' => $decision]);
    }

    private function fresh()
    {
        return booked_pavilions::withReleased()->find($this->booking->bookingID);
    }

    public function test_a_transfer_moves_the_exhibitor_without_changing_the_payment()
    {
        $invoice = advice_notes::find($this->booking->advice_note_id)->only(['total_amount', 'amount_paid', 'balance', 'advice_note_status']);
        $from = $this->booking->pavilionID;
        $to = $this->freeSpace();

        $this->transfer($to)->assertSessionHas('success');
        $this->assertSame($to, $this->fresh()->pavilionID);
        $this->assertSame('UNDER_REVIEW', $this->fresh()->transferStatus);

        $this->decide('APPROVED')->assertSessionHas('success');
        $this->assertSame('APPROVED', $this->fresh()->transferStatus);
        $this->assertSame($invoice, advice_notes::find($this->booking->advice_note_id)->only(array_keys($invoice)));
        $this->assertFalse(booked_pavilions::where('pavilionID', $from)->where('exhibition_year', $this->booking->exhibition_year)->exists());
    }

    public function test_a_booth_can_move_to_a_whole_space_and_back()
    {
        // Both directions: moving from a whole space used to crash after the booking had already moved.
        $whole = $this->freeSpace(true);
        $booth = $this->freeSpace();

        $this->transfer($whole)->assertSessionHas('success');
        $this->decide('APPROVED')->assertSessionHas('success');
        $this->transfer($booth)->assertSessionHas('success');
        $this->decide('APPROVED')->assertSessionHas('success');

        $this->assertSame($booth, $this->fresh()->pavilionID);
        $this->assertSame(4, BookingMovement::where('booking_id', $this->booking->bookingID)->count());
    }

    public function test_every_move_stays_in_the_history()
    {
        $start = $this->booking->pavilionID;
        $whole = $this->freeSpace(true);
        $booth = $this->freeSpace();

        $this->transfer($whole);
        $this->decide('APPROVED');
        $this->transfer($booth);

        $moves = BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'TRANSFER_REQUESTED')->get();
        $this->assertTrue($moves->contains(fn ($m) => $m->from_space === $start && $m->to_space === $whole));
        $this->assertTrue($moves->contains(fn ($m) => $m->from_space === $whole && $m->to_space === $booth));
    }

    public function test_rejecting_moves_the_exhibitor_back()
    {
        $from = $this->booking->pavilionID;

        $this->transfer($this->freeSpace());
        $this->decide('REJECTED')->assertSessionHas('success');

        $this->assertSame($from, $this->fresh()->pavilionID);
        $this->assertSame('UNTRANSFERED', $this->fresh()->transferStatus);
        $this->assertSame('TRANSFER_REJECTED', BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'TRANSFER_REJECTED')->value('action'));
    }

    public function test_the_officer_who_requested_cannot_decide()
    {
        $this->transfer($this->freeSpace());

        $this->decide('APPROVED', $this->first)->assertSessionHas('fail', 'A different officer must decide this transfer.');
        $this->assertSame('UNDER_REVIEW', $this->fresh()->transferStatus);
    }

    public function test_a_taken_space_cannot_be_a_destination()
    {
        $other = booked_pavilions::where('exhibition_year', $this->booking->exhibition_year)->where('bookingID', '!=', $this->booking->bookingID)->first();

        $this->transfer($other->pavilionID)->assertSessionHas('fail', 'That space is no longer available. Please select another.');
        $this->assertSame($this->booking->pavilionID, $this->fresh()->pavilionID);
    }

    public function test_a_booking_under_review_cannot_be_moved_again()
    {
        $this->transfer($this->freeSpace());
        $this->transfer($this->freeSpace(true))->assertSessionHas('fail', 'This booking already has a transfer under review.');
    }

    public function test_the_transfer_list_can_be_opened_with_moves_in_it()
    {
        $this->transfer($this->freeSpace());

        $this->as($this->second)->withSession(['liveEvent' => $this->booking->exhibition_year])
            ->get(route('booking_transfer.index', ['eventName' => $this->booking->exhibition_year]))
            ->assertOk()->assertSee('Review Transfer')->assertSee('Moved From');
    }

    public function test_a_dearer_space_creates_an_invoice_for_the_difference_only()
    {
        $original = advice_notes::find($this->booking->advice_note_id)->only(['total_amount', 'amount_paid', 'balance']);
        $paid = $this->price($this->booking->pavilionID);
        $to = $this->freeSpace(false, $paid);
        $extra = round($this->price($to) - $paid, 2);

        $this->transfer($to);
        $this->assertSame(0, BookingMovement::whereNotNull('extra_invoice_id')->where('booking_id', $this->booking->bookingID)->count());
        $this->decide('APPROVED')->assertSessionHas('success');

        $invoice = advice_notes::find(BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'TRANSFER_APPROVED')->value('extra_invoice_id'));
        $this->assertSame('UNDER_REVIEW', $invoice->advice_note_status);
        $this->assertSame($this->booking->companyID, $invoice->company_id);
        $this->assertEqualsWithDelta($invoice->vat ? round($extra * 1.18, 2) : $extra, (float) $invoice->total_amount, 0.01);
        $this->assertStringContainsString($this->booking->advice_note_id, $invoice->advice_note_description);
        $this->assertSame($original, advice_notes::find($this->booking->advice_note_id)->only(array_keys($original)));
    }

    public function test_a_cheaper_space_creates_no_invoice()
    {
        $invoices = advice_notes::count();

        $this->transfer($this->freeSpace(false, null, $this->price($this->booking->pavilionID)));
        $this->decide('APPROVED')->assertSessionHas('success');

        $this->assertSame($invoices, advice_notes::count());
    }

    public function test_moving_down_then_up_only_charges_above_what_was_covered()
    {
        $paid = $this->price($this->booking->pavilionID);
        $cheaper = $this->freeSpace(false, null, $paid);

        $this->transfer($cheaper);
        $this->decide('APPROVED');

        // Back up to the same price level: already covered, so no invoice.
        $sameLevel = $this->controllerCall('availableSpaces', $this->booking->exhibition_year)->where('currency', 'TZS')
            ->where('space_status', 'UNRESERVED')->where('price', '>', $this->price($cheaper))->where('price', '<=', $paid)->first();
        $invoices = advice_notes::count();
        if ($sameLevel) {
            $this->transfer($sameLevel->id);
            $this->decide('APPROVED');
            $this->assertSame($invoices, advice_notes::count());
        }

        $dearer = $this->freeSpace(false, $paid);
        $this->transfer($dearer);
        $this->decide('APPROVED');

        $last = BookingMovement::where('booking_id', $this->booking->bookingID)->whereNotNull('extra_invoice_id')->first();
        $this->assertEqualsWithDelta($this->price($dearer) - $paid, (float) $last->extra_amount, 0.01);
    }

    public function test_rejecting_a_dearer_move_creates_no_invoice()
    {
        $invoices = advice_notes::count();

        $this->transfer($this->freeSpace(false, $this->price($this->booking->pavilionID)));
        $this->decide('REJECTED');

        $this->assertSame($invoices, advice_notes::count());
    }

    public function test_a_move_between_currencies_is_refused()
    {
        $usd = $this->controllerCall('availableSpaces', $this->booking->exhibition_year)->where('currency', 'USD')->where('price', '>', 0)->first();
        if (! $usd) {
            $this->markTestSkipped('No free USD space.');
        }

        $this->transfer($usd->id)->assertSessionHas('fail');
        $this->assertSame($this->booking->pavilionID, $this->fresh()->pavilionID);
    }

    public function test_an_older_transfer_can_be_approved_without_creating_an_invoice()
    {
        $to = $this->freeSpace(false, $this->price($this->booking->pavilionID));
        $this->booking->update(['oldPavilionId' => $this->booking->pavilionID, 'pavilionID' => $to, 'transferStatus' => 'UNDER_REVIEW', 'transferredBy' => $this->first->user_uuid]);
        $invoices = advice_notes::count();

        $this->decide('APPROVED')->assertSessionHas('success');

        $this->assertSame($invoices, advice_notes::count());
        $this->assertSame('APPROVED', $this->fresh()->transferStatus);
    }
}
