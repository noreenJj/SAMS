<?php

namespace Tests\Feature;

use App\Models\advice_note\advice_notes;
use App\Models\booking\booked_pavilions;
use App\Models\booking\BookingMovement;
use App\Models\settings\events;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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
        $this->assertSame('SAC/TEST/001', BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'ON_HOLD')->value('reference'));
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

    public function test_hold_requires_a_reference_and_no_upload()
    {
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

    public function test_a_customer_cannot_put_a_booking_on_hold()
    {
        $this->hold($this->customer)->assertSessionHas('fail', config('Messages.401'));
        $this->assertSame('ACTIVE', $this->status());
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

    public function test_the_second_officer_finds_holds_and_transfers_on_the_transfer_list()
    {
        config(['global.ALLOW_SAME_OFFICER_RELEASE' => false]);
        $release = 'data-target="#release'.$this->booking->bookingID.'"';
        $url = route('booking_transfer.index');

        $this->hold();
        $this->as($this->second)->get($url)->assertOk()->assertSee('SAC/TEST/001')->assertSee($release, false);
        $this->as($this->first)->get($url)->assertOk()->assertSee('Another officer must release it')->assertDontSee($release, false);

        $this->release()->assertSessionHas('success');
        $this->as($this->second)->get($url)->assertOk()->assertDontSee('SAC/TEST/001');
    }

    public function test_the_second_officer_can_review_a_transfer_from_the_list()
    {
        $review = 'data-target="#approve'.$this->booking->bookingID.'"';
        $this->transfer($this->freeSpace())->assertSessionHas('success');

        $this->as($this->second)->get(route('booking_transfer.index'))->assertOk()->assertSee($review, false);
        $this->as($this->first)->get(route('booking_transfer.index'))->assertOk()->assertDontSee($review, false);
        $this->decide('APPROVED')->assertSessionHas('success');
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

    public function test_the_invoice_shows_the_new_space_once_the_transfer_is_approved()
    {
        $id = $this->booking->advice_note_id;
        $old = \App\Services\InvoiceSpace::label($this->booking->pavilionID);
        $to = $this->freeSpace();
        $new = \App\Services\InvoiceSpace::label($to);
        \DB::table('particulars')->where('advice_note_id', $id)->where('particular_name', 'Space Fee')->delete();
        \DB::table('particulars')->insert(['particular_id' => 'TEST-LINE', 'advice_note_id' => $id, 'particular_name' => 'Space Fee', 'particular_quantity' => 18,
            'cost_for_one_particular' => 100000, 'type_of_currency' => 'TZS', 'particular_description' => "{$old}1, {$old}, OTHER-9"]);
        $line = fn () => \DB::table('particulars')->where('particular_id', 'TEST-LINE')->first();

        $this->transfer($to)->assertSessionHas('success');
        $this->assertSame("{$old}1, {$old}, OTHER-9", $line()->particular_description);
        $this->decide('REJECTED');
        $this->assertSame("{$old}1, {$old}, OTHER-9", $line()->particular_description);

        $this->transfer($to);
        $this->decide('APPROVED')->assertSessionHas('success');
        $this->assertSame("{$old}1, {$new}, OTHER-9", $line()->particular_description);
        $this->assertEquals([18, 100000], [$line()->particular_quantity, $line()->cost_for_one_particular]);
        $this->as($this->first)->get(route('adviceNotes.show', $id))->assertOk()->assertSee($new);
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

    public function test_the_transfer_list_only_offers_the_current_event()
    {
        $current = events::where('event_status', 1)->first();
        $older = events::where('event_status', '!=', 1)->first();
        if (! $older) {
            $this->markTestSkipped('Needs an older event.');
        }

        // An old bookmark that names another event changes nothing.
        $this->as($this->first)->get(route('booking_transfer.index', ['eventName' => $older->event_id]))
            ->assertOk()->assertViewHas('event', fn ($event) => $event->event_id === $current->event_id)
            ->assertSee($current->event_name)->assertDontSee($older->event_id)->assertDontSee('name="eventName"', false);

        // The same for a new transfer, also when the officer has switched SAMS to another event.
        $this->as($this->first)->withSession(['liveEvent' => $older->event_id])
            ->get(route('booking_transfer.create', ['companyName' => $this->booking->companyID]))
            ->assertOk()->assertViewHas('booking', fn ($rows) => $rows->contains('bookingID', $this->booking->bookingID)
                && $rows->every(fn ($row) => $row->event_name === $current->event_name));
    }

    public function test_the_company_list_only_offers_companies_that_can_be_transferred()
    {
        $current = events::where('event_status', 1)->value('event_id');
        $booked = booked_pavilions::withReleased()->where('exhibition_year', $current)->pluck('companyID');
        $other = DB::table('companies')->where('status', 1)->whereNotIn('companyID', $booked->filter())->first();
        $mine = DB::table('companies')->where('companyID', $this->booking->companyID)->first();
        DB::table('companies')->where('companyID', $mine->companyID)->update(['status' => 1]);
        $search = fn ($company, $extra) => collect($this->as($this->first)
            ->getJson(route('search_companies', ['q' => $company->registrationID] + $extra))->assertOk()->json())->pluck('companyID');

        $this->assertContains($mine->companyID, $search($mine, ['booked' => 1]));
        $this->assertNotContains($other->companyID, $search($other, ['booked' => 1]));
        $this->assertContains($other->companyID, $search($other, []), 'Other screens still find every company.');

        $this->as($this->first)->get(route('booking_transfer.create', ['companyName' => $other->companyID]))
            ->assertOk()->assertSee('has no space in the current event');
    }

    public function test_a_booking_without_an_invoice_opens_but_cannot_move_to_a_dearer_space()
    {
        $this->booking->update(['advice_note_id' => null]);
        $this->as($this->first)->get(route('booking_transfer.create', ['companyName' => $this->booking->companyID]))
            ->assertOk()->assertSee('No invoice')->assertSee('Transfer Exhibitor');

        $from = $this->booking->pavilionID;
        $price = $this->price($from);
        $this->transfer($this->freeSpace(false, $price))->assertSessionHas('fail', fn ($m) => str_contains($m, 'has no invoice'));
        $this->assertSame($from, $this->fresh()->pavilionID);

        $cheaper = $this->freeSpace(false, null, $price);
        $this->transfer($cheaper)->assertSessionHas('success');
        $this->decide('APPROVED')->assertSessionHas('success');
        $this->assertSame('APPROVED', $this->fresh()->transferStatus);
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

    /** Moves to a dearer space and returns [the new space, its extra invoice]. */
    private function moveUp(): array
    {
        $to = $this->freeSpace(false, $this->price($this->booking->pavilionID));
        $this->transfer($to);
        $this->decide('APPROVED')->assertSessionHas('success', fn ($m) => str_contains($m, 'NOT paid yet'));

        return [$to, advice_notes::find(BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'TRANSFER_APPROVED')->value('extra_invoice_id'))];
    }

    public function test_an_unpaid_extra_invoice_is_never_shown_as_paid()
    {
        advice_notes::where('advice_note_id', $this->booking->advice_note_id)->update(['total_amount' => 1000, 'amount_paid' => 1000]);
        [$to, $extra] = $this->moveUp();
        $occupant = function () use ($to) {
            $method = new \ReflectionMethod(\App\Http\Controllers\booking\SpaceOccupancyController::class, 'bookings');
            $method->setAccessible(true);

            return $method->invoke(app(\App\Http\Controllers\booking\SpaceOccupancyController::class), $this->booking->exhibition_year)[$to]
                ->firstWhere('bookingID', $this->booking->bookingID);
        };

        $this->assertSame('partial', $occupant()->payment);
        $this->assertEqualsWithDelta($extra->total_amount, $occupant()->balance, 0.01);
        $url = route('booking_transfer.create', ['companyName' => $this->booking->companyID]);
        $this->as($this->first)->get($url)->assertOk()->assertSee($extra->advice_note_id)->assertSee('NOT PAID');
        $this->as($this->first)->get(route('space_occupancy'))->assertOk()->assertSee($extra->advice_note_id);

        $extra->update(['amount_paid' => $extra->total_amount]);
        $this->assertSame('paid', $occupant()->payment);
        $this->as($this->first)->get($url)->assertOk()->assertDontSee('NOT PAID');
    }

    public function test_a_cancelled_extra_invoice_covers_nothing()
    {
        $base = $this->price($this->booking->pavilionID);
        [$to, $extra] = $this->moveUp();
        $this->assertEqualsWithDelta($this->price($to), $this->controllerCall('coveredFee', $this->booking->bookingID, $to), 0.01);

        $extra->update(['advice_note_status' => 'CANCELED']);
        $this->assertEqualsWithDelta($base, $this->controllerCall('coveredFee', $this->booking->bookingID, $to), 0.01);
        $this->as($this->first)->get(route('booking_transfer.create', ['companyName' => $this->booking->companyID]))->assertOk()->assertSee('Not billed');

        // The next dear space is billed in full above the original price again, not given away.
        $next = $this->freeSpace(false, $base);
        $this->transfer($next);
        $this->decide('APPROVED')->assertSessionHas('success');
        $last = BookingMovement::where('booking_id', $this->booking->bookingID)->where('to_space', $next)->where('action', 'TRANSFER_APPROVED')->first();
        $this->assertEqualsWithDelta($this->price($next) - $base, (float) $last->extra_amount, 0.01);
    }

    public function test_a_booking_with_a_cancelled_invoice_cannot_move_to_a_dearer_space()
    {
        advice_notes::where('advice_note_id', $this->booking->advice_note_id)->update(['advice_note_status' => 'CANCELED']);

        $this->transfer($this->freeSpace(false, $this->price($this->booking->pavilionID)))->assertSessionHas('fail', fn ($m) => str_contains($m, 'would undercharge'));
        $this->assertSame($this->booking->pavilionID, $this->fresh()->pavilionID);
    }

    /** Rates are set in Space Settings and can change after a client was billed. */
    public function test_the_difference_uses_what_was_billed_and_the_new_space_todays_rate()
    {
        $from = $this->booking->pavilionID;
        $size = (float) DB::table('booths')->where('boothID', $from)->value('boothSize');
        $category = DB::table('booths')->where('boothID', $from)->value('booth_category');
        DB::table('particulars')->where('advice_note_id', $this->booking->advice_note_id)->where('particular_name', 'Space Fee')->delete();
        DB::table('particulars')->insert(['particular_id' => 'TEST-LINE', 'advice_note_id' => $this->booking->advice_note_id, 'particular_name' => 'Space Fee',
            'particular_quantity' => $size, 'cost_for_one_particular' => 70000, 'type_of_currency' => 'TZS', 'particular_description' => \App\Services\InvoiceSpace::label($from)]);
        DB::table('booth_categories')->where('booth_category_id', $category)->update(['category_cost' => 123000]);

        $to = $this->controllerCall('availableSpaces', $this->booking->exhibition_year)->first(fn ($s) => $s->currency === 'TZS' && $s->price > $size * 123000);
        $this->transfer($to->id)->assertSessionHas('success');
        $this->decide('APPROVED')->assertSessionHas('success');

        $extra = BookingMovement::where('booking_id', $this->booking->bookingID)->where('action', 'TRANSFER_APPROVED')->value('extra_amount');
        $this->assertEqualsWithDelta($to->size * $to->rate - $size * 70000, (float) $extra, 0.01);
    }

    public function test_an_invoice_without_a_space_fee_blocks_a_dearer_move()
    {
        $to = $this->freeSpace(false, $this->price($this->booking->pavilionID));
        DB::table('particulars')->where('advice_note_id', $this->booking->advice_note_id)->where('particular_name', 'Space Fee')->delete();

        $this->transfer($to)->assertSessionHas('fail', fn ($m) => str_contains($m, 'does not show what this space was billed'));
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

    private function freeForeignSpace()
    {
        $usd = $this->controllerCall('availableSpaces', $this->booking->exhibition_year)->where('currency', 'USD')->where('price', '>', 0)->first();
        if (! $usd) {
            $this->markTestSkipped('No free USD space.');
        }

        return $usd->id;
    }

    public function test_local_and_international_spaces_cannot_be_swapped()
    {
        $local = $this->booking->pavilionID;
        $foreign = $this->freeForeignSpace();

        $this->transfer($foreign)->assertSessionHas('fail', 'A local space (TZS) cannot be transferred to an international space (USD).');
        $this->assertSame($local, $this->fresh()->pavilionID);

        $this->booking->update(['pavilionID' => $foreign]);
        $this->transfer($this->freeSpace())->assertSessionHas('fail', 'An international space (USD) cannot be transferred to a local space (TZS).');
        $this->assertSame($foreign, $this->fresh()->pavilionID);
    }

    public function test_an_older_transfer_to_the_other_side_can_only_be_rejected()
    {
        $local = $this->booking->pavilionID;
        $this->booking->update(['oldPavilionId' => $local, 'pavilionID' => $this->freeForeignSpace(), 'transferStatus' => 'UNDER_REVIEW', 'transferredBy' => $this->first->user_uuid]);

        $this->decide('APPROVED')->assertSessionHas('fail', 'A local space (TZS) cannot be transferred to an international space (USD).');
        $this->assertSame('UNDER_REVIEW', $this->fresh()->transferStatus);
        $this->decide('REJECTED')->assertSessionHas('success');
        $this->assertSame($local, $this->fresh()->pavilionID);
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

    private function exportedSheet(array $query = [])
    {
        $response = $this->as($this->first)->get(route('space_occupancy.export', $query));
        $response->assertOk();

        return \PhpOffice\PhpSpreadsheet\IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();
    }

    public function test_the_free_spaces_export_lists_each_space_with_its_size_and_a_total()
    {
        $page = $this->as($this->first)->get(route('space_occupancy'));
        $totals = $page->viewData('totals');

        $rows = $this->exportedSheet(['status' => 'free'])->toArray();

        $this->assertSame('Size (m2)', $rows[0][3]);
        $this->assertCount($totals['free'] + 2, $rows);
        $this->assertSame('Total', end($rows)[0]);
        $this->assertEqualsWithDelta($totals['free_size'], (float) end($rows)[3], 0.01);
        $page->assertSee(number_format($totals['free_size'], 1));
    }

    public function test_the_export_follows_the_search()
    {
        $company = DB::table('companies')->where('companyID', $this->booking->companyID)->value('companyName');

        $rows = $this->exportedSheet(['status' => 'booked', 'q' => $company])->toArray();

        $this->assertGreaterThan(2, count($rows) + 1);
        $this->assertSame($company, $rows[1][7]);
    }

    public function test_a_company_name_cannot_run_as_a_formula_in_the_export()
    {
        DB::table('companies')->where('companyID', $this->booking->companyID)->update(['companyName' => '=HYPERLINK("http://evil.test")', 'companyPhone' => '255712345678']);

        $sheet = $this->exportedSheet(['status' => 'booked', 'q' => 'hyperlink']);

        $this->assertSame(\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING, $sheet->getCell('H2')->getDataType());
        $this->assertSame('=HYPERLINK("http://evil.test")', $sheet->getCell('H2')->getValue());
        $this->assertSame('255712345678', $sheet->getCell('J2')->getValue());
    }

    public function test_a_customer_cannot_download_the_export()
    {
        $this->as($this->customer)->get(route('space_occupancy.export'))->assertSessionHas('fail', config('Messages.401'));
    }

    private function report(string $route, array $query = [])
    {
        return $this->as($this->second)->get(route($route, $query));
    }

    private function reportRows($response): array
    {
        return $response->viewData('rows')->all();
    }

    public function test_the_suspended_report_shows_each_hold_and_its_outcome()
    {
        $this->hold();
        $rows = $this->reportRows($this->report('booking_reports.suspended')->assertOk());
        $row = collect($rows)->firstWhere(6, 'SAC/TEST/001');

        $this->assertNotNull($row);
        $this->assertSame('Still on hold', $row[9]);

        $this->release();
        $row = collect($this->reportRows($this->report('booking_reports.suspended')))->firstWhere(6, 'SAC/TEST/001');
        $this->assertSame('Released', $row[9]);
        $this->assertSame(trim($this->second->first_name.' '.$this->second->last_name), $row[11]);
    }

    public function test_the_suspended_report_filters_by_event_and_date()
    {
        $this->hold();
        $other = \App\Models\settings\events::where('event_id', '!=', $this->booking->exhibition_year)->value('event_id');

        $this->assertNotNull(collect($this->reportRows($this->report('booking_reports.suspended', ['event' => 'all'])))->firstWhere(6, 'SAC/TEST/001'));
        $this->assertNull(collect($this->reportRows($this->report('booking_reports.suspended', ['event' => $other])))->firstWhere(6, 'SAC/TEST/001'));
        $this->assertNull(collect($this->reportRows($this->report('booking_reports.suspended', ['from' => now()->addDay()->toDateString()])))->firstWhere(6, 'SAC/TEST/001'));
        $this->assertNotNull(collect($this->reportRows($this->report('booking_reports.suspended', ['from' => now()->toDateString(), 'to' => now()->toDateString()])))->firstWhere(6, 'SAC/TEST/001'));
    }

    public function test_the_relocated_report_shows_each_move_with_its_decision()
    {
        $from = $this->booking->pavilionID;
        $to = $this->freeSpace();
        $names = $this->controllerCall('spacePrice', $to)['label'];

        $this->transfer($to);
        $this->decide('APPROVED');

        $row = collect($this->reportRows($this->report('booking_reports.relocated')))->first(function ($row) {
            return $row[6] === 'Test move';
        });
        $this->assertNotNull($row);
        $this->assertStringContainsString($names, $row[5]);
        $this->assertNotSame('', $row[4]);
        $this->assertSame('Approved', $row[8]);
        $this->assertSame('Full history', $row[11]);
    }

    public function test_the_relocated_report_includes_older_transfers()
    {
        $older = booked_pavilions::where('exhibition_year', $this->booking->exhibition_year)->whereNotNull('oldPavilionId')->count();
        if (! $older) {
            $this->markTestSkipped('No older transfers in this event.');
        }

        $rows = collect($this->reportRows($this->report('booking_reports.relocated')));

        $this->assertGreaterThanOrEqual($older, $rows->filter(function ($row) {
            return Str::startsWith($row[11], 'Older transfer');
        })->count());
    }

    public function test_the_reports_download_as_excel_with_the_same_rows()
    {
        $this->hold();
        $shown = count($this->reportRows($this->report('booking_reports.suspended', ['event' => 'all'])));

        $response = $this->report('booking_reports.suspended', ['event' => 'all', 'export' => 1])->assertOk();
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet()->toArray();

        $this->assertSame('Held on', $sheet[0][0]);
        $this->assertCount($shown + 1, $sheet);
    }

    public function test_a_customer_cannot_open_the_reports()
    {
        $this->as($this->customer)->get(route('booking_reports.suspended'))->assertSessionHas('fail', config('Messages.401'));
        $this->as($this->customer)->get(route('booking_reports.relocated'))->assertSessionHas('fail', config('Messages.401'));
    }
}
