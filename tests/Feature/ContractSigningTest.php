<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Backend of the Flutter contract-signing app. Runs against a copy of real data
 * and rolls back. Never add RefreshDatabase here.
 */
class ContractSigningTest extends TestCase
{
    use DatabaseTransactions;

    private $company;
    private $exhibitor;
    private $outsider;
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::where('role', 34)->first();
        $users = User::where('role', '<>', 34)->whereNotIn('role', [20, 21])->limit(2)->get();
        if (!$this->admin || $users->count() < 2) {
            $this->markTestSkipped('Needs a copy of live data with an SAC Officer and two other users.');
        }

        $this->company = (object) [
            'companyID' => (string) Str::uuid(),
            'registrationID' => 'TEST-' . strtoupper(Str::random(8)),
        ];
        DB::table('companies')->insert([
            'companyID' => $this->company->companyID,
            'companyName' => 'Contract Test Ltd',
            'registrationID' => $this->company->registrationID,
            'status' => 1,
        ]);

        [$this->exhibitor, $this->outsider] = $users;
        $this->exhibitor->forceFill(['myCompany' => $this->company->companyID])->save();
        $this->outsider->forceFill(['myCompany' => DB::table('companies')->where('companyID', '<>', $this->company->companyID)->value('companyID')])->save();
    }

    private function as($user)
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    private function invoice(float $total, float $paid, string $status = 'APPROVED'): void
    {
        DB::table('advice_notes')->insert([
            'advice_note_id' => (string) Str::uuid(),
            'user_id' => $this->exhibitor->user_uuid ?? 'test',
            'company_id' => $this->company->companyID,
            'change_currency' => 'NO',
            'advice_note_status' => $status,
            'event' => DB::table('events')->where('event_status', 1)->value('event_id'),
            'control_number' => '99' . random_int(1000000000, 9999999999),
            'total_amount' => $total,
            'amount_paid' => $paid,
            'balance' => $total - $paid,
            'currency' => 'TZS',
            'updated_at' => now(),
        ]);
    }

    private function status($user = null)
    {
        return $this->as($user ?: $this->exhibitor)->getJson(route('contract.api.status', ['registrationID' => $this->company->registrationID]));
    }

    private function sign(string $type, $user = null)
    {
        return $this->as($user ?: $this->exhibitor)->post(route('contract.api.sign'), [
            'registration_id' => $this->company->registrationID,
            'signer_type' => $type,
            'first_name' => 'Asha',
            'middle_name' => 'J',
            'last_name' => 'Mrisho',
            'qualification' => 'Director',
            'address' => 'P.O. Box 1, Moshi',
            'signature_image' => UploadedFile::fake()->image('signature.png', 600, 220),
        ], ['Accept' => 'application/json']);
    }

    public function test_guests_are_sent_to_login()
    {
        $this->get(route('contract.signing', ['registrationID' => $this->company->registrationID]))->assertRedirect(route('login'));
        $this->getJson(route('contract.api.status', ['registrationID' => $this->company->registrationID]))->assertStatus(401);
    }

    public function test_exhibitor_sees_own_contract_but_not_others()
    {
        $this->status()->assertOk()
            ->assertJsonPath('registration_id', $this->company->registrationID)
            ->assertJsonPath('company.name', 'Contract Test Ltd')
            ->assertJsonPath('next_signer', 'exhibitor')
            ->assertJsonPath('is_complete', false)
            ->assertJsonPath('payment', null);

        $this->status($this->outsider)->assertStatus(403);
        $this->status($this->admin)->assertOk();
    }

    public function test_open_redirects_to_the_flutter_app()
    {
        $this->as($this->exhibitor)->get(route('contract.signing', ['registrationID' => $this->company->registrationID]))
            ->assertRedirect('/flutter/contract-signing/index.html?registrationID=' . urlencode($this->company->registrationID));
        $this->as($this->exhibitor)->get(route('contracts.my-contract'))
            ->assertRedirect(route('contract.signing', ['registrationID' => $this->company->registrationID]));
        $this->as($this->outsider)->get(route('contract.signing', ['registrationID' => $this->company->registrationID]))->assertStatus(403);
    }

    public function test_cannot_sign_until_paid()
    {
        $this->sign('exhibitor')->assertStatus(422);

        $this->invoice(1000000, 400000);
        $this->status()->assertJsonPath('payment.is_paid', false)->assertJsonPath('payment.balance', 600000);
        $this->sign('exhibitor')->assertStatus(422);
        $this->assertSame(0, DB::table('signed_contracts')->where('registration_id', $this->company->registrationID)->count());
    }

    public function test_cancelled_invoice_does_not_count_as_paid()
    {
        $this->invoice(1000000, 0, 'CANCELED');
        DB::table('advice_notes')->where('company_id', $this->company->companyID)->update(['balance' => 0]);

        $this->status()->assertJsonPath('payment', null);
        $this->sign('exhibitor')->assertStatus(422);
    }

    public function test_title_and_address_are_required()
    {
        $this->invoice(1000000, 1000000);

        $this->as($this->exhibitor)->post(route('contract.api.sign'), [
            'registration_id' => $this->company->registrationID, 'signer_type' => 'exhibitor',
            'first_name' => 'Asha', 'middle_name' => 'J', 'last_name' => 'Mrisho',
            'signature_image' => UploadedFile::fake()->image('signature.png', 600, 220),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors(['qualification', 'address']);
    }

    public function test_witness_may_sign_before_the_exhibitor()
    {
        $this->invoice(1000000, 1000000);

        $this->sign('witness')->assertOk()->assertJsonPath('next_signer', 'exhibitor')->assertJsonPath('is_complete', false);
        $this->sign('witness')->assertStatus(422);
        $this->sign('exhibitor')->assertOk()->assertJsonPath('is_complete', true)->assertJsonPath('next_signer', null);

        $rows = DB::table('signed_contracts')->where('registration_id', $this->company->registrationID)->orderBy('id')->get();
        $this->assertSame(['witness', 'exhibitor'], $rows->pluck('signer_type')->all());
        $this->assertSame($rows[1]->id, (int) $rows[0]->related_signature_id);
        $this->assertSame($rows[0]->id, (int) $rows[1]->related_signature_id);
    }

    public function test_exhibitor_then_witness_then_complete()
    {
        $this->invoice(1000000, 1000000);

        $this->sign('exhibitor')->assertOk()->assertJsonPath('next_signer', 'witness')->assertJsonCount(1, 'signatures');
        $this->sign('exhibitor')->assertStatus(422)->assertJsonPath('message', 'The exhibitor has already signed this contract. Reload the page to continue.');

        $done = $this->sign('witness', $this->admin)->assertOk()
            ->assertJsonPath('is_complete', true)
            ->assertJsonPath('next_signer', null)
            ->assertJsonPath('signatures.0.full_name', 'Asha J Mrisho');

        $this->sign('witness')->assertStatus(422);

        $rows = DB::table('signed_contracts')->where('registration_id', $this->company->registrationID)->orderBy('id')->get();
        $this->assertCount(2, $rows);
        $this->assertSame($rows[1]->id, (int) $rows[0]->related_signature_id);
        $this->assertSame($rows[0]->id, (int) $rows[1]->related_signature_id);
        Storage::disk('public')->assertExists($rows[0]->signature_path);

        $url = $done->json('signatures.0.image_url');
        $this->as($this->exhibitor)->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->as($this->outsider)->get($url)->assertStatus(403);
    }

    public function test_signature_must_be_a_png_and_names_are_required()
    {
        $this->invoice(1000000, 1000000);

        $this->as($this->exhibitor)->post(route('contract.api.sign'), [
            'registration_id' => $this->company->registrationID,
            'signer_type' => 'exhibitor',
            'first_name' => 'Asha',
            'signature_image' => UploadedFile::fake()->create('evil.php', 1, 'text/x-php'),
        ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['middle_name', 'last_name', 'signature_image']);
    }

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private function boardSigning(string $name, string $sigId): void
    {
        Cache::forget('contract-organiser:current');
        config([
            'contract.organiser_from' => now()->subDay()->toDateString(),
            'contract.board_signing' => ['url' => 'https://board.test', 'token' => 'tok', 'timeout' => 2],
        ]);
        Http::fake(['board.test/*' => Http::response([
            'full_name' => $name,
            'position_title' => 'Secretary', // the board's title, not printed
            'signature_id' => $sigId,
            'signature_png_base64' => self::PNG,
        ])]);
    }

    public function test_original_page_until_the_organiser_date()
    {
        $this->status()->assertJsonPath('organiser', null);

        config(['contract.organiser_from' => now()->addDay()->toDateString()]);
        $this->status()->assertJsonPath('organiser', null);
    }

    public function test_unsigned_contract_shows_todays_dg_from_board_signing()
    {
        Storage::fake('local');
        $this->boardSigning('EPHRAIM MAFURU', 'sig-1');

        $this->status()->assertJsonPath('organiser.name', 'EPHRAIM MAFURU')
            ->assertJsonPath('organiser.title', 'Director General')
            ->assertJsonPath('organiser.signature_url', route('contract.api.organiser-signature', ['registrationID' => $this->company->registrationID], false));
        Http::assertSent(fn ($r) => $r->hasHeader('Authorization', 'Bearer tok')
            && $r->url() === 'https://board.test/api/v1/integrations/organiser-signature');

        $this->as($this->exhibitor)->get(route('contract.api.organiser-signature', ['registrationID' => $this->company->registrationID]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->as($this->outsider)->get(route('contract.api.organiser-signature', ['registrationID' => $this->company->registrationID]))
            ->assertStatus(403);
    }

    public function test_signed_contract_keeps_the_dg_it_was_signed_under()
    {
        Storage::fake('local');
        $this->boardSigning('EPHRAIM MAFURU', 'sig-1');
        $this->invoice(1000000, 1000000);
        $this->sign('exhibitor')->assertOk()->assertJsonPath('organiser.name', 'EPHRAIM MAFURU');
        $this->assertSame(1, DB::table('contract_organisers')->where('registration_id', $this->company->registrationID)->count());

        // The DG changes in board_signing: this contract does not.
        $this->boardSigning('NEXT DG', 'sig-2');
        $this->status()->assertJsonPath('organiser.name', 'EPHRAIM MAFURU');
    }

    public function test_exhibitor_signed_before_the_date_keeps_the_original_page()
    {
        $this->boardSigning('EPHRAIM MAFURU', 'sig-1');
        $this->invoice(1000000, 1000000);
        $this->sign('exhibitor')->assertOk();
        DB::table('signed_contracts')->where('registration_id', $this->company->registrationID)->update(['created_at' => now()->subMonth()]);
        DB::table('contract_organisers')->where('registration_id', $this->company->registrationID)->delete();

        $this->status()->assertJsonPath('organiser', null);
    }

    public function test_board_signing_down_still_uses_new_layout_with_blank_dg()
    {
        Cache::forget('contract-organiser:current');
        config([
            'contract.organiser_from' => now()->subDay()->toDateString(),
            'contract.board_signing' => ['url' => 'https://board.test', 'token' => 'tok', 'timeout' => 2],
        ]);
        Http::fake(['board.test/*' => Http::response(['message' => 'More than one active user'], 409)]);

        $this->status()->assertJsonPath('organiser.name', '')->assertJsonPath('organiser.signature_url', '');
    }

    public function test_contracts_management_lists_signed_contracts_for_admins_only()
    {
        $this->invoice(1000000, 1000000);
        $this->sign('exhibitor')->assertOk();

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        if (!$this->admin->can('view-contracts')) {
            $this->admin->givePermissionTo('view-contracts');
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }

        $this->as($this->admin)->get('/contracts-management')->assertOk()
            ->assertSee('Contract Test Ltd')
            ->assertSee($this->company->registrationID);

        // All staff (account_type 1) pass SAMS's gates; external accounts need the permission.
        $external = User::where('account_type', 2)->get()->first(fn ($u) => !$u->hasPermissionTo('view-contracts'));
        if ($external) {
            $this->as($external)->get('/contracts-management')->assertForbidden();
        }
    }

    public function test_menu_seeder_points_manage_contracts_at_the_management_page()
    {
        $menu = fn () => DB::table('level_two_menuses');
        $menu()->where('level_two_common_name', 'Manage Contracts')->delete();
        $row = ['level_two_menu_status' => 1, 'level_two_icon_name' => 'icon-file-text2', 'level_two_gate_name' => 'view-contracts',
            'upper_level_id' => '8c947bcc-a035-484f-8060-adc9c8d7a49a', 'level_two_menu_created_at' => now()];
        $wrong = (string) Str::uuid();
        $second = (string) Str::uuid();
        $menu()->insert($row + ['level_two_menu_id' => $wrong, 'level_two_common_name' => 'Manage Contracts', 'level_two_menu_link' => '/sac/contract']);
        $menu()->insert($row + ['level_two_menu_id' => $second, 'level_two_common_name' => 'Contract Versions', 'level_two_menu_link' => 'contract.index']);

        ob_start();
        (new \Database\Seeders\ContractsMenuSeeder())->run();
        (new \Database\Seeders\ContractsMenuSeeder())->run();
        ob_end_clean();

        $link = $menu()->where('level_two_common_name', 'Manage Contracts')->pluck('level_two_menu_link');
        $this->assertSame(['contracts.index'], $link->all());
        $this->assertSame(url('contracts-management'), menu_link_url($link[0]));
        $this->assertEquals(0, $menu()->where('level_two_menu_id', $second)->value('level_two_menu_status'));
    }

    public function test_exhibitor_sidebar_link_opens_their_own_contract_in_the_app()
    {
        $this->assertStringContainsString("route('contracts.my-contract')", file_get_contents(resource_path('views/layouts/sidebar.blade.php')));
        $url = $this->as($this->exhibitor)->get(route('contracts.my-contract'))->assertRedirect()->headers->get('Location');
        $this->assertStringContainsString($this->company->registrationID, $url);
    }

    // ---- Contract before badges, stickers and extra services ----

    private $reached;

    private function event(): string
    {
        return DB::table('events')->where('event_status', 1)->value('event_id');
    }

    private function booth(): void
    {
        DB::table('booked_pavilions')->insert([
            'bookingID' => (string) Str::uuid(), 'userID' => $this->exhibitor->user_uuid,
            'companyID' => $this->company->companyID, 'exhibition_year' => $this->event(),
            'pavilionID' => DB::table('pavilions')->value('pavilionID'),
        ]);
    }

    private function gate()
    {
        return app(\App\Services\ContractGate::class)->unsigned($this->company->companyID);
    }

    /** What the rule does to a request, without running the real controller. */
    private function pass(array $input, $user, $response = null, bool $ajax = false)
    {
        $request = \Illuminate\Http\Request::create('/x', 'POST', $input);
        if ($ajax) {
            $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        }
        $request->setUserResolver(fn () => $user);
        $route = (new \Illuminate\Routing\Route('POST', '/x', []))->bind($request);
        $request->setRouteResolver(fn () => $route);
        $request->setLaravelSession(app('session.store'));
        $this->reached = false;

        return (new \App\Http\Middleware\RequireSignedContract())->handle($request, function () use ($response) {
            $this->reached = true;

            return $response ?? back()->with('success', 'ok');
        });
    }

    public function test_companies_taking_part_without_a_complete_contract_must_sign()
    {
        $this->assertNull($this->gate(), 'nothing booked or paid yet');
        $this->booth();
        $this->assertNotNull($this->gate());
        $booth = fn ($status) => DB::table('booked_pavilions')->where('companyID', $this->company->companyID)->update(['booking_status' => $status]);
        $booth('RELEASED');
        $this->assertNull($this->gate(), 'booth given up');
        $booth('ACTIVE');

        $this->invoice(1000000, 1000000);
        $this->sign('exhibitor')->assertOk();
        $this->assertNotNull($this->gate(), 'the witness is still missing');
        $this->sign('witness')->assertOk();
        $this->assertNull($this->gate());

        // A contract from another fair does not count.
        $other = DB::table('events')->where('event_status', 0)->value('event_id');
        DB::table('signed_contracts')->where('registration_id', $this->company->registrationID)->update(['event_id' => $other]);
        $this->assertNotNull($this->gate());
        config(['contract.required_for_extras' => false]);
        $this->assertNull($this->gate());
    }

    public function test_exhibitor_without_a_booth_record_signs_once_they_have_paid()
    {
        $this->invoice(500000, 0);
        $this->assertNull($this->gate(), 'may still place and pay the first order');
        DB::table('advice_notes')->where('company_id', $this->company->companyID)->update(['amount_paid' => '500000', 'balance' => '0']);
        $this->assertNotNull($this->gate());
        $this->sign('exhibitor')->assertOk();
        $this->sign('witness')->assertOk();
        $this->assertNull($this->gate());
    }

    public function test_exhibitor_is_stopped_and_staff_are_warned()
    {
        $external = User::where('account_type', 2)->first();
        $staff = User::where('account_type', 1)->first();
        $this->booth();

        foreach (['company_id', 'customer_name'] as $field) {
            $this->pass([$field => $this->company->companyID], $external);
            $this->assertFalse($this->reached);
            $this->assertStringContainsString('must sign', session('fail'));
        }
        $json = $this->pass(['company_id' => $this->company->companyID], $external, null, true)->getData(true);
        $this->assertSame(2, $json['status']);

        session()->flush();
        $this->pass(['company_id' => $this->company->companyID], $staff);
        $this->assertTrue($this->reached);
        $this->assertStringContainsString('Saved, but', session('warning'));
        $json = $this->pass(['company_id' => $this->company->companyID], $staff, response()->json(['status' => 1, 'success' => 'ok']), true)->getData(true);
        $this->assertStringContainsString('Saved, but', $json['success']);
    }

    public function test_the_rule_is_on_every_route_that_adds_badges_stickers_or_services()
    {
        foreach (['exhibitors_list.store', 'reuse_badges.store', 'reuse_badges.update', 'stickers.store', 'book-services.store'] as $name) {
            $this->assertContains('contract.signed', app('router')->getRoutes()->getByName($name)->gatherMiddleware(), $name);
        }

        $this->exhibitor->forceFill(['account_type' => 2])->save();
        $this->booth();
        $before = DB::table('service_charges')->count();
        $this->as($this->exhibitor)->post(route('book-services.store'), ['customer_name' => $this->company->companyID, 'service_name' => 'x', 'service_quantity' => 1])
            ->assertRedirect()->assertSessionHas('fail');
        $this->assertStringContainsString('must sign', session('fail'));
        $this->assertSame($before, DB::table('service_charges')->count());

        // Reusing last year's badge: the company comes from the badge itself.
        $member = (string) Str::uuid();
        DB::table('company_members')->insert(['member_id' => $member, 'company_id' => $this->company->companyID,
            'first_name' => 'A', 'last_name' => 'B', 'event' => $this->event(), 'member_image' => 'x', 'badge_status' => 'PRINTED', 'scan_count' => 0,
            'member_group' => DB::table('badge_groups')->value('group_id')]);
        $this->as($this->exhibitor)->put(route('reuse_badges.update', $member), ['first_name' => 'A', 'last_name' => 'B'])
            ->assertSessionHas('fail');
        $this->assertStringContainsString('must sign', session('fail'));
    }

    public function test_each_fair_has_its_own_contract()
    {
        $this->invoice(1000000, 1000000);
        $this->sign('exhibitor')->assertOk();
        $this->sign('witness')->assertOk();
        $old = $this->event();
        $new = DB::table('events')->where('event_status', 0)->value('event_id');
        DB::table('events')->where('event_id', $old)->update(['event_status' => 0]);
        DB::table('events')->where('event_id', $new)->update(['event_status' => 1]);

        // Next fair: unsigned again, and last fair's payment does not count.
        $this->status()->assertJsonPath('is_complete', false)->assertJsonPath('payment', null);
        $this->sign('exhibitor')->assertStatus(422);

        // The earlier contract still opens from Contracts Management.
        $this->as($this->admin)->get(route('contract.signing', ['registrationID' => $this->company->registrationID, 'event' => $old]));
        $this->getJson(route('contract.api.status', ['registrationID' => $this->company->registrationID]))
            ->assertJsonPath('is_complete', true);
    }

    public function test_manager_of_a_second_company_can_open_its_contract()
    {
        $this->status($this->outsider)->assertStatus(403);
        DB::table('company_admins')->insert(['referenceId' => (string) Str::uuid(), 'companyId' => $this->company->companyID, 'adminId' => $this->outsider->user_uuid]);
        $this->status($this->outsider)->assertOk();
    }

    public function test_request_pages_show_the_sign_button_to_exhibitors()
    {
        $this->exhibitor->forceFill(['account_type' => 2])->save();
        $this->booth();
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->exhibitor->givePermissionTo(['View Member Badges', 'Book Services', 'View Stickers']);
        $id = $this->company->companyID;
        foreach ([route('exhibitors_list.edit', $id), route('reuse_badges.show', $id), route('stickers.show', $id), route('book-services.index')] as $url) {
            $this->as($this->exhibitor)->withSession(['liveEvent' => $this->event()])->get($url)
                ->assertOk()->assertSee('Sign contract')->assertSee($this->company->registrationID);
        }
    }

    public function test_exhibitor_dashboard_shows_their_company_booth_and_invoices()
    {
        $this->exhibitor->forceFill(['account_type' => 2])->save();
        DB::table('company_admins')->where('adminId', $this->exhibitor->user_uuid)->delete();
        DB::table('company_admins')->insert(['referenceId' => (string) Str::uuid(), 'companyId' => $this->company->companyID, 'adminId' => $this->exhibitor->user_uuid]);
        $this->booth();
        $this->invoice(1000000, 400000);

        $page = $this->as($this->exhibitor)->get(route('dashboard'))->assertOk()
            ->assertSee('Contract Test Ltd')->assertDontSee('No company is linked')->assertSee('600,000.00 TZS');
        $this->assertSame(1, $page->viewData('myBooths'));
        $this->assertSame(1, $page->viewData('myInvoices'));
    }
}
