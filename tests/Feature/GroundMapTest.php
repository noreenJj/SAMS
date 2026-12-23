<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Sabasaba ground map. varlecon.com is always faked here.
 * Never add RefreshDatabase: this runs against a copy of real data.
 */
class GroundMapTest extends TestCase
{
    use DatabaseTransactions;

    private $admin;
    private $officer;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Cache::flush();
        config(['ground_map.admin_key' => 'secret-key', 'ground_map.api_url' => 'https://varlecon.test/api']);
        config(['logging.channels.ground_map.path' => storage_path('logs/ground-map-test.log')]);
        $this->admin = User::where('role', 20)->first();
        $this->officer = User::where('role', 34)->first();
        if (!$this->admin || !$this->officer) {
            $this->markTestSkipped('Needs a copy of live data.');
        }
    }

    protected function tearDown(): void
    {
        @unlink(storage_path('logs/ground-map-test.log'));
        parent::tearDown();
    }

    private function published($version = 5, $name = 'Main Gate')
    {
        return ['venueId' => 'saba-saba', 'configVersion' => $version, 'zones' => [['name' => $name, 'major' => 1]]];
    }

    private function unlock()
    {
        $this->actingAs($this->admin)->postJson('/ground-map-api/unlock', ['phrase' => 'edit saba-saba'])->assertOk();
    }

    public function test_visitor_sees_the_map_but_never_the_key()
    {
        Http::fake(['*/config*' => Http::response($this->published())]);
        $this->get('/live-map')->assertRedirect('/ground-map/index.html');
        $r = $this->getJson('/ground-map-api/map')->assertOk()
            ->assertJsonPath('map.zones.0.name', 'Main Gate')->assertJsonPath('can_edit', false);
        $this->assertStringNotContainsString('secret-key', $r->getContent());
        Storage::disk('local')->assertExists('ground-map/saba-saba/versions/5.json');
    }

    public function test_last_copy_is_shown_when_varlecon_is_down_or_sends_rubbish()
    {
        Http::fakeSequence('*/config*')->pushResponse(Http::response($this->published()))
            ->push('oops', 500)->push(['zones' => []], 200);
        $this->getJson('/ground-map-api/map')->assertJsonPath('map.configVersion', 5);
        foreach ([1, 2] as $_) {
            Cache::flush();
            $this->getJson('/ground-map-api/map')->assertOk()->assertJsonPath('map.configVersion', 5);
        }
    }

    public function test_shipped_copy_is_shown_when_there_was_never_a_sync()
    {
        Http::fake(['*' => Http::response('', 503)]);
        $r = $this->getJson('/ground-map-api/map')->assertOk()->assertJsonPath('synced_at', null);
        $this->assertGreaterThan(100, count($r->json('map.zones')));
    }

    public function test_varlecon_is_asked_once_per_interval()
    {
        Http::fake(['*/config*' => Http::response($this->published())]);
        $this->getJson('/ground-map-api/map');
        $this->getJson('/ground-map-api/map');
        Http::assertSentCount(1);
    }

    public function test_only_admins_who_typed_the_phrase_can_edit()
    {
        Http::fake(['*' => Http::response(['ok' => true])]);
        $this->putJson('/ground-map-api/admin/zones/1', ['name' => 'X'])->assertUnauthorized();

        $this->actingAs($this->officer)->postJson('/ground-map-api/unlock', ['phrase' => 'edit saba-saba'])->assertForbidden();
        $this->actingAs($this->officer)->putJson('/ground-map-api/admin/zones/1', ['name' => 'X'])->assertForbidden();

        $this->flushSession();
        $this->actingAs($this->admin)->putJson('/ground-map-api/admin/zones/1', ['name' => 'X'])->assertStatus(423);
        $this->actingAs($this->admin)->postJson('/ground-map-api/unlock', ['phrase' => 'edit'])->assertStatus(422);
        $this->actingAs($this->admin)->putJson('/ground-map-api/admin/zones/1', ['name' => 'X'])->assertStatus(423);
        Http::assertNothingSent();

        $this->unlock();
        $this->putJson('/ground-map-api/admin/zones/1', ['name' => 'X', 'label' => ''])->assertOk();
        Http::assertSent(fn ($r) => $r->url() === 'https://varlecon.test/api/admin/zones/1' && $r->method() === 'PUT'
            && $r->hasHeader('X-Api-Key', 'secret-key') && $r->hasHeader('Content-Type', 'application/json')
            && $r->body() === '{"name":"X","label":""}');
        $this->assertStringContainsString($this->admin->email, file_get_contents(storage_path('logs/ground-map-test.log')));
    }

    public function test_editing_locks_again()
    {
        Http::fake(['*' => Http::response(['ok' => true])]);
        $this->unlock();
        $this->travel(31)->minutes();
        $this->putJson('/ground-map-api/admin/zones/1', ['name' => 'X'])->assertStatus(423);
        $this->travelBack();
        $this->unlock();
        $this->postJson('/ground-map-api/lock')->assertOk();
        $this->deleteJson('/ground-map-api/admin/zones/1')->assertStatus(423);
    }

    public function test_calls_the_editor_never_makes_are_refused()
    {
        Http::fake(['*' => Http::response(['ok' => true])]);
        $this->unlock();
        $this->deleteJson('/ground-map-api/admin/venues/1')->assertNotFound();
        $this->postJson('/ground-map-api/admin/venues', ['slug' => 'x'])->assertNotFound();
        $this->postJson('/ground-map-api/admin/venues/other/publish', ['confirm' => 'publish saba-saba'])->assertNotFound();
        $this->putJson('/ground-map-api/admin/zones/1/../../venues/1', [])->assertNotFound();
        Http::assertNothingSent();
    }

    public function test_publishing_needs_its_own_phrase_and_refreshes_the_copy()
    {
        Http::fake([
            '*/publish' => Http::response(['ok' => true, 'configVersion' => 9, 'zones' => 1]),
            '*/config*' => Http::response($this->published(9, 'New Gate')),
        ]);
        $this->unlock();
        $url = '/ground-map-api/admin/venues/saba-saba/publish';
        $this->postJson($url, ['amenityColors' => ['gate' => '#fff']])->assertStatus(422);
        Http::assertNothingSent();
        $this->postJson($url, ['confirm' => 'publish saba-saba', 'amenityColors' => ['gate' => '#fff']])->assertOk();
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/publish') && $r->body() === '{"amenityColors":{"gate":"#fff"}}');
        $this->getJson('/ground-map-api/map')->assertJsonPath('map.zones.0.name', 'New Gate');
    }

    public function test_without_a_key_nobody_can_edit()
    {
        config(['ground_map.admin_key' => null]);
        Http::fake(['*/config*' => Http::response($this->published())]);
        $this->actingAs($this->admin)->getJson('/ground-map-api/map')
            ->assertJsonPath('can_edit', false)->assertJsonPath('edit_key_missing', true);
        $this->postJson('/ground-map-api/unlock', ['phrase' => 'edit saba-saba'])->assertForbidden();
    }

    public function test_a_pin_is_put_on_the_map_and_its_qr_code_opens_there()
    {
        $staff = User::where('account_type', 1)->first();
        $payload = ['code' => 'test-qr-1', 'name' => 'Test Corner', 'type' => 'junction'];
        $id = $this->actingAs($staff)->postJson('/admin/live-map/waypoints', $payload)->assertOk()->json('id');
        $src = '/ground-map/index.html?place=Test+Corner';
        $this->get('/live-map?from=TEST-QR-1')->assertSee($src, false)->assertDontSee('at=', false);

        $url = "/admin/live-map/waypoints/$id/position";
        $this->patchJson($url, ['ground_x' => 'abc', 'ground_y' => 5])->assertStatus(422);
        $this->patchJson($url, ['ground_x' => 2100, 'ground_y' => 1950.5])->assertOk();
        $this->get('/live-map?from=TEST-QR-1')->assertSee('at=2100%2C1950.5', false);
        $this->patchJson('/admin/live-map/waypoints/0/position', ['ground_x' => 1, 'ground_y' => 1])->assertNotFound();

        $exhibitor = User::where('account_type', 2)->first();
        $this->flushSession(); // a new login
        $this->actingAs($exhibitor)->patchJson($url, ['ground_x' => 1, 'ground_y' => 1])->assertForbidden();
    }
}
