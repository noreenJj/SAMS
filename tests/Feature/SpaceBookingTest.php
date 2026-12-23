<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\NewExhibitorDemoSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * A space can be booked once per event. Runs against a copy of real data and
 * rolls back. Never add RefreshDatabase here.
 */
class SpaceBookingTest extends TestCase
{
    use DatabaseTransactions;

    private $event;
    private $exhibitor;
    private $company;
    private $booth;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        $this->event = DB::table('events')->where('event_status', 1)->value('event_id');
        DB::table('default_settings')->update(['applicationStatus' => 'OPEN']);
        $this->artisan('db:seed', ['--class' => NewExhibitorDemoSeeder::class]);
        $this->exhibitor = User::where('email', 'rehema@practice.test')->first();
        $this->company = DB::table('companies')->where('companyID', $this->exhibitor->myCompany)->first();
        $this->booth = $this->openBooths()->first();
        if (!$this->booth) {
            $this->markTestSkipped('Needs a copy of live data with an open booth.');
        }
    }

    /** Open booths for this company's sector, in a hall nobody has booked anything in. */
    private function openBooths()
    {
        $taken = DB::table('booked_pavilions')->where('exhibition_year', $this->event)->pluck('pavilionID');

        return DB::table('area_distributions as d')->join('booths as b', 'b.boothID', '=', 'd.spaceId')
            ->join('booth_categories as c', 'c.booth_category_id', '=', 'b.booth_category')
            ->join('pavilions as p', 'p.pavilionID', '=', 'b.pavilionID')
            ->join('space_categories as s', 's.category_id', '=', 'p.pavilionCategory')->where('s.category_event', $this->event)
            ->where('d.participants', $this->company->companySector)->where('p.whoCanBook', 'ANY')
            ->where('p.space_status', 'UNRESERVED')->where('b.bookingStatus', 'UNRESERVED')
            ->whereNotIn('b.boothID', $taken)->whereNotIn('b.pavilionID', $taken)
            ->orderBy('b.boothID')->distinct()->get(['b.boothID', 'b.boothNo', 'b.pavilionID', 'p.pavilionCategory']);
    }

    private function book(array $spaces)
    {
        $this->flushSession();

        return $this->actingAs($this->exhibitor)->withSession(['liveEvent' => $this->event])->from('/exhibition_space_booking')
            ->post(route('booking.store'), ['company_name' => $this->company->companyID, 'spaceName' => $spaces]);
    }

    private function takenBySomeoneElse(string $space, string $status = 'ACTIVE'): void
    {
        $other = DB::table('company_admins')->where('companyId', '<>', $this->company->companyID)->first();
        DB::table('booked_pavilions')->insert(['bookingID' => (string) Str::uuid(), 'userID' => $other->adminId, 'companyID' => $other->companyId,
            'pavilionID' => $space, 'exhibition_year' => $this->event, 'booking_status' => $status]);
    }

    private function mine(): int
    {
        return DB::table('booked_pavilions')->where('companyID', $this->company->companyID)->count();
    }

    public function test_a_free_booth_is_booked_once_even_if_sent_twice()
    {
        $this->book([$this->booth->boothID, $this->booth->boothID])->assertSessionHas('success');
        $this->assertSame(1, $this->mine());
    }

    public function test_a_taken_or_held_booth_is_refused_and_nothing_is_charged()
    {
        foreach (['ACTIVE', 'ON_HOLD'] as $status) {
            DB::table('booked_pavilions')->where('pavilionID', $this->booth->boothID)->where('exhibition_year', $this->event)->delete();
            $this->takenBySomeoneElse($this->booth->boothID, $status);
            $this->book([$this->booth->boothID])->assertSessionHas('fail', fn ($m) => str_contains($m, 'has been booked by other customer'));
        }
        $this->assertSame(0, $this->mine());
        $this->assertSame(0, DB::table('service_charges')->where('company_id', $this->company->companyID)->count());
    }

    public function test_a_released_booth_can_be_booked_again()
    {
        $this->takenBySomeoneElse($this->booth->boothID, 'RELEASED');
        $this->book([$this->booth->boothID])->assertSessionHas('success');
    }

    public function test_a_booth_is_refused_when_its_hall_is_booked_whole()
    {
        $this->takenBySomeoneElse($this->booth->pavilionID);
        $this->book([$this->booth->boothID])->assertSessionHas('fail');
        $this->assertSame(0, $this->mine());
    }

    public function test_a_whole_hall_is_refused_when_a_booth_in_it_is_booked()
    {
        $this->takenBySomeoneElse($this->booth->boothID);
        $this->book([$this->booth->pavilionID])->assertSessionHas('fail', fn ($m) => str_contains($m, 'has been booked by other customer'));
        $this->assertSame(0, $this->mine());
    }

    public function test_browse_and_book_opens_the_main_booking_page()
    {
        $this->book([]);
        $page = route('booking.show', ['booking' => $this->booth->pavilionID]);
        $this->get(route('customer_spaces.create', ['pavilionID' => $this->booth->pavilionID]))->assertRedirect($page);
        $this->get(route('customer_spaces.create', ['boothID' => $this->booth->boothID]))->assertRedirect($page);
        $this->get($page)->assertOk()->assertSee('Browse & Book Booth', false)->assertSessionMissing('moduleNo');
        $this->post(route('customer_spaces.store'), ['booth' => 1, 'booth_name' => [$this->booth->boothID], 'product' => ['x']])->assertSessionHas('fail');
        $this->assertSame(0, DB::table('booked_booths')->where('userID', $this->exhibitor->user_uuid)->count());
    }

    public function test_hall_list_marks_only_the_taken_booth()
    {
        $this->takenBySomeoneElse($this->booth->boothID);
        $response = $this->actingAs($this->exhibitor)->get(route('exhibition_space_booking.show', $this->booth->pavilionCategory))->assertOk();
        $this->assertTrue($response->viewData('bookedBooths')->pluck('boothID')->contains($this->booth->boothID));
        $free = $this->openBooths()->firstWhere('pavilionID', $this->booth->pavilionID);
        if ($free) {
            $response->assertSee('boothID=' . $free->boothID, false);
        }
        $response->assertDontSee('boothID=' . $this->booth->boothID, false);

        // A reserved booth is not offered either.
        if ($free) {
            DB::table('booths')->where('boothID', $free->boothID)->update(['bookingStatus' => 'RESERVED']);
            $this->get(route('exhibition_space_booking.show', $this->booth->pavilionCategory))->assertDontSee('boothID=' . $free->boothID, false);
        }
    }
}
