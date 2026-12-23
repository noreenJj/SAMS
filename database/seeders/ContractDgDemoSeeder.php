<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * TEST DATA ONLY: a demo company whose contract was signed today by the
 * exhibitor and the witness, to check that page 5 shows the current DG from
 * board_signing (needs CONTRACT_ORGANISER_FROM on or before today).
 *
 *   php artisan db:seed --class=ContractDgDemoSeeder
 *   CONTRACT_DEMO_REMOVE=1 php artisan db:seed --class=ContractDgDemoSeeder   (removes it)
 *
 * Open: /contract-signing?registrationID=DEMO-DG-0001 (as an admin).
 * Never run on production.
 */
class ContractDgDemoSeeder extends Seeder
{
    private const REG = 'DEMO-DG-0001';

    public function run()
    {
        if (app()->environment('production')) {
            $this->command->error('Refusing to add demo contract data in production.');
            return;
        }

        $this->remove();
        if (env('CONTRACT_DEMO_REMOVE')) {
            $this->command->info('Demo contract ' . self::REG . ' removed.');
            return;
        }

        DB::transaction(function () {
            DB::table('companies')->insert([
                'companyID' => (string) Str::uuid(),
                'companyName' => 'DEMO CONTRACT COMPANY LTD (TEST)',
                'registrationID' => self::REG,
                'status' => 1,
            ]);

            $now = now();
            $exhibitorId = DB::table('signed_contracts')->insertGetId($this->row('exhibitor', 'ASHA', 'JUMA', 'MRISHO', 'MANAGING DIRECTOR', $now));
            $witnessId = DB::table('signed_contracts')->insertGetId($this->row('witness', 'BARAKA', 'PETER', 'MSHANA', 'FINANCE MANAGER', $now->copy()->addMinute()));

            DB::table('signed_contracts')->where('id', $exhibitorId)->update(['related_signature_id' => $witnessId]);
            DB::table('signed_contracts')->where('id', $witnessId)->update(['related_signature_id' => $exhibitorId]);
        });

        $this->command->info('Demo contract ' . self::REG . ' signed today by exhibitor and witness.');
        $this->command->info('Open /contract-signing?registrationID=' . self::REG . ' as an admin.');
        if (empty(config('contract.organiser_from'))) {
            $this->command->warn('CONTRACT_ORGANISER_FROM is not set: page 5 will show the original DG.');
        }
    }

    private function row(string $type, string $first, string $middle, string $last, string $qualification, $at): array
    {
        $path = 'signatures/' . self::REG . "_{$type}_demo.png";
        Storage::disk('public')->put($path, file_get_contents(__DIR__ . "/assets/demo_{$type}.png"));

        return [
            'registration_id' => self::REG,
            'event_id' => \App\Services\ContractGate::currentEventId(),
            'signer_type' => $type,
            'first_name' => $first,
            'middle_name' => $middle,
            'last_name' => $last,
            'qualification' => $qualification,
            'address' => 'P.O. BOX 0000, DAR ES SALAAM (DEMO)',
            'signature_path' => $path,
            'created_at' => $at,
            'updated_at' => $at,
        ];
    }

    private function remove(): void
    {
        foreach (DB::table('signed_contracts')->where('registration_id', self::REG)->pluck('signature_path') as $path) {
            Storage::disk('public')->delete($path);
        }
        DB::table('signed_contracts')->where('registration_id', self::REG)->delete();
        DB::table('contract_organisers')->where('registration_id', self::REG)->delete();
        DB::table('companies')->where('registrationID', self::REG)->delete();
    }
}
