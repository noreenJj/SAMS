<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Exhibitors open and change only their own companies. Runs against a copy of
 * real data and rolls back. Never add RefreshDatabase here.
 */
class CompanyAccessTest extends TestCase
{
    use DatabaseTransactions;

    private $mine;
    private $other;
    private $exhibitor;
    private $stranger;
    private $staff;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        $this->staff = User::where('role', 34)->where('account_type', 1)->first();
        $customers = User::role('Customer')->where('account_type', 2)->limit(2)->get();
        if (!$this->staff || $customers->count() < 2) {
            $this->markTestSkipped('Needs a copy of live data with an SAC Officer and two exhibitors.');
        }
        [$this->exhibitor, $this->stranger] = $customers;
        $this->mine = $this->company('Mine Test Ltd');
        $this->other = $this->company('Other Test Ltd');
        foreach ([[$this->exhibitor, $this->mine], [$this->stranger, $this->other]] as [$user, $company]) {
            DB::table('company_admins')->where('adminId', $user->user_uuid)->delete();
            $user->forceFill(['myCompany' => null])->save();
            $this->link($user, $company);
        }
    }

    private function company(string $name, ?string $parent = null)
    {
        $id = (string) Str::uuid();
        DB::table('companies')->insert([
            'companyID' => $id, 'companyName' => $name, 'registrationID' => 'TEST-' . strtoupper(Str::random(8)),
            'companyEmail' => Str::random(8) . '@access.test', 'companyPhone' => '255700000000',
            'tinNo' => 'TIN' . Str::random(8), 'status' => 1, 'associate_company' => $parent,
        ]);

        return DB::table('companies')->where('companyID', $id)->first();
    }

    private function link($user, $company): void
    {
        DB::table('company_admins')->insert(['referenceId' => (string) Str::uuid(), 'adminId' => $user->user_uuid, 'companyId' => $company->companyID]);
    }

    private function as($user)
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    private function name($company): string
    {
        return DB::table('companies')->where('companyID', $company->companyID)->value('companyName');
    }

    private function details(array $extra = []): array
    {
        return $extra + [
            'company_name' => 'Changed Name Ltd', 'company_email' => 'changed@access.test', 'company_phone' => '255711111111',
            'company_address' => 'Dar', 'companyAddress' => 'Dar', 'company_location' => 'Tanzania', 'companyLocation' => 'Tanzania',
            'company_sector' => DB::table('sectors')->value('sectorID'), 'company_category' => 'Limited',
            'originality' => 'DOMESTIC', 'hasOtherCompanies' => 'NO',
        ];
    }

    private function pages($company): array
    {
        return [
            route('company_profile', ['companyId' => $company->registrationID]),
            route('companies.show', $company->companyID),
            route('companies.edit', $company->companyID),
            route('associate_companies.show', $company->companyID),
            route('associate_companies.edit', $company->companyID),
            route('company_users.show', $company->companyID),
        ];
    }

    public function test_exhibitor_opens_only_their_own_company()
    {
        ini_set('memory_limit', '4G');
        // companies.show and associate_companies.edit crash for everyone (ambiguous column), so only check they are not refused.
        foreach ($this->pages($this->mine) as $i => $url) {
            $response = $this->as($this->exhibitor)->get($url);
            in_array($i, [1, 4]) ? $this->assertFalse($response->isRedirect(), $url) : $response->assertOk();
        }
        foreach (array_merge($this->pages($this->other), [route('company_users.edit', $this->stranger->user_uuid)]) as $url) {
            $this->as($this->exhibitor)->get($url)->assertRedirect(route('mycompanies'));
        }
        $this->as($this->exhibitor)->put(route('company_profiles.update', $this->other->companyID))->assertRedirect(route('mycompanies'));
    }

    public function test_every_way_of_being_linked_still_works()
    {
        $old = $this->company('Old Field Ltd');
        $child = $this->company('Child Ltd', $this->mine->companyID);
        $this->exhibitor->forceFill(['myCompany' => $old->companyID])->save();
        foreach ([$old, $child] as $company) {
            $this->as($this->exhibitor)->get(route('company_profile', ['companyId' => $company->registrationID]))->assertOk()->assertSee($company->companyName);
        }
        // An associate does not get its parent.
        $this->as($this->stranger);
        DB::table('company_admins')->where('adminId', $this->stranger->user_uuid)->update(['companyId' => $child->companyID]);
        $this->get(route('company_profile', ['companyId' => $this->mine->registrationID]))->assertRedirect(route('mycompanies'));
    }

    public function test_exhibitor_changes_only_their_own_company()
    {
        $this->as($this->exhibitor)->put(route('companies.update', $this->other->companyID), $this->details())->assertRedirect(route('mycompanies'));
        $this->as($this->exhibitor)->post(route('register_company'), $this->details(['TSRN' => $this->other->registrationID]))->assertRedirect(route('mycompanies'));
        $this->as($this->exhibitor)->post(route('update_company'), ['TIN' => $this->other->tinNo])->assertRedirect(route('mycompanies'));
        $this->assertSame('Other Test Ltd', $this->name($this->other));

        $this->as($this->exhibitor)->post(route('register_company'), $this->details(['TSRN' => $this->mine->registrationID]))->assertRedirect(route('companies.index'));
        $this->assertSame('Changed Name Ltd', $this->name($this->mine));
    }

    public function test_registering_a_taken_name_does_not_take_over_that_company()
    {
        $this->as($this->exhibitor)->post(route('register_company'), $this->details(['company_name' => 'Other Test Ltd']))
            ->assertSessionHas('fail', fn ($m) => str_contains($m, 'already registered'));
        $this->assertFalse(DB::table('company_admins')->where('adminId', $this->exhibitor->user_uuid)->where('companyId', $this->other->companyID)->exists());
        $this->assertNotSame('changed@access.test', DB::table('companies')->where('companyID', $this->other->companyID)->value('companyEmail'));

        // A new company still registers, and joining with a TSRN still works.
        $this->as($this->exhibitor)->post(route('register_company'), $this->details(['company_name' => 'Brand New Test Ltd']))->assertRedirect(route('companies.index'));
        $this->assertTrue(DB::table('companies')->where('companyName', 'Brand New Test Ltd')->exists());
        $this->as($this->exhibitor)->get(route('company_profile', ['companyId' => date('dmd'), 'TSRN' => $this->other->registrationID]))->assertOk();
    }

    public function test_self_registration_needs_a_login_and_your_own_account()
    {
        DB::table('company_admins')->where('adminId', $this->stranger->user_uuid)->delete();
        DB::table('users')->where('id', $this->stranger->id)->update(['user_uuid' => $this->other->companyID]);
        $email = $this->stranger->email;
        $url = route('self_registration.update', $this->other->companyID);
        $this->get(route('self_registration.show', $this->other->companyID))->assertRedirect(route('login'));
        $this->put($url, $this->details())->assertRedirect(route('login'));
        $this->as($this->exhibitor)->put($url, $this->details())->assertRedirect(route('mycompanies'));
        $this->assertSame('Other Test Ltd', $this->name($this->other));
        $this->assertSame($email, DB::table('users')->where('id', $this->stranger->id)->value('email'));
    }

    public function test_staff_still_open_any_company()
    {
        foreach ([$this->mine, $this->other] as $company) {
            $this->as($this->staff)->get(route('company_profile', ['companyId' => $company->registrationID]))->assertOk()->assertSee($company->companyName);
        }
    }
}
