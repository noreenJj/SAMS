<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdviceWithholdingTest extends TestCase
{
    private bool $allowed = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        DB::statement("CREATE TABLE advice_notes (
            advice_note_id TEXT PRIMARY KEY, advice_note_status TEXT DEFAULT 'UNDER_REVIEW',
            total_amount NUMERIC DEFAULT 118, balance NUMERIC DEFAULT 118,
            amount_paid NUMERIC DEFAULT 0, total_vat_amount NUMERIC DEFAULT 18,
            with_holding_tax NUMERIC DEFAULT 0, sp_invoice_no TEXT, control_number TEXT, approved_at TEXT
        )");
        DB::table('advice_notes')->insert(['advice_note_id' => 'INV-TEST']);
        $user = \Mockery::mock(User::class)->makePartial();
        $user->forceFill(['id' => 1]);
        $user->shouldReceive('can')->andReturnUsing(fn ($ability) => $ability === 'view-advice-note' || $this->allowed);
        $this->actingAs($user);
    }

    public function test_replacing_and_clearing_a_deduction(): void
    {
        foreach ([['amount', '3.15', 3.15], ['percent', '33.33', 6], ['percent', '100', 18], ['amount', '0', 0]] as [$mode, $value, $amount]) {
            $this->post(route('adviceNotes.withholding', 'INV-TEST'), compact('mode', 'value'))
                ->assertSessionHasNoErrors()->assertSessionHas('success');
            $this->assertDatabaseHas('advice_notes', [
                'with_holding_tax' => $amount, 'total_vat_amount' => 18,
                'total_amount' => 118 - $amount, 'balance' => 118 - $amount,
            ]);
        }
    }

    public function test_permissions_limits_and_invoice_state(): void
    {
        $url = route('adviceNotes.withholding', 'INV-TEST');
        $data = ['mode' => 'amount', 'value' => '1'];
        $this->allowed = false;
        $this->post($url, $data)->assertForbidden();
        $this->allowed = true;
        foreach ([['amount','18.01'], ['amount','-1'], ['percent','100.01'], ['amount','1.001']] as [$mode, $value]) {
            $this->post($url, compact('mode', 'value'))->assertSessionHasErrors('value');
        }
        foreach (['sp_invoice_no' => 'SP', 'control_number' => '123', 'approved_at' => now(), 'amount_paid' => 1,
                  'advice_note_status' => 'CANCELED', 'total_vat_amount' => 0] as $column => $value) {
            $old = DB::table('advice_notes')->value($column);
            DB::table('advice_notes')->update([$column => $value]);
            $this->post($url, $data)->assertSessionHasErrors('value');
            DB::table('advice_notes')->update([$column => $old]);
        }
        $this->assertDatabaseHas('advice_notes', ['total_amount' => 118, 'with_holding_tax' => 0]);
    }

    public function test_customer_invoice_and_billing_payload(): void
    {
        DB::statement("ALTER TABLE advice_notes ADD currency TEXT DEFAULT 'TZS'");
        DB::statement("ALTER TABLE advice_notes ADD company_id TEXT");
        DB::statement("ALTER TABLE advice_notes ADD event TEXT");
        DB::statement("ALTER TABLE advice_notes ADD payment_mode INTEGER");
        DB::statement("ALTER TABLE advice_notes ADD advice_note_deadline TEXT DEFAULT '2027-01-01'");
        DB::statement('CREATE TABLE events (event_id TEXT, event_name TEXT)');
        DB::statement('CREATE TABLE companies (companyID TEXT, sp_customer_no TEXT)');
        DB::statement('CREATE TABLE particulars (advice_note_id TEXT, gfs_code TEXT, particular_quantity INTEGER,
            cost_for_one_particular NUMERIC, type_of_currency TEXT, contain_vat INTEGER)');
        DB::statement("INSERT INTO particulars VALUES ('INV-TEST', 'A', 2, 50, 'TZS', 1)");
        $this->post(route('adviceNotes.withholding', 'INV-TEST'), ['mode' => 'percent', 'value' => '25'])
            ->assertSessionHas('success');

        $billing = new class {
            use \App\Traits\BillingTrait;
            public array $payload;
            public function RequestInvoiceToBilling($id, $data)
            {
                $this->payload = $data;
            }
        };
        $billing->CreateBill('INV-TEST');
        $billing->GenerateInvoice('INV-TEST');
        $this->assertEquals(100, $billing->payload['amount']);
        $this->assertEquals(4.5, $billing->payload['withholding_tax']);
        $item = \App\Models\advice_note\advice_notes::findOrFail('INV-TEST');
        $this->assertEquals(113.5, $item->balance);
        $particulars = DB::table('particulars')->get()->each(function ($line) {
            $line->particular_name = 'Space';
            $line->particular_category = $line->particular_description = '';
        });
        $this->view('advice_note.invoice', compact('item', 'particulars'))
            ->assertSee('colspan="3">Withholding Tax</td>', false)
            ->assertSeeInOrder(['VAT (18%)', '18.00 TZS', 'Withholding Tax', '4.50 TZS', 'TOTAL', '113.50 TZS']);
        $this->view('advice_note.withholding', compact('item'))->assertSee('Percent of VAT');
    }
}
