<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContractVersionSeeder extends Seeder
{
    public function run()
    {
        // Check if contracts already exist
        $exists = DB::table('contract_versions')->count();

        if ($exists == 0) {
            // Create sample contract versions
            $contracts = [
                [
                    'version_id' => (string) Str::uuid(),
                    'exhibition_year' => '2027',
                    'document_type' => 'CONTRACT',
                    'version_number' => 'v1.0',
                    'content' => "DAR ES SALAAM INTERNATIONAL TRADE FAIR (DITF) 2027\n\nPARTICIPATION CONTRACT\n\nThis contract is between Tanzania Trade Development Authority (TanTrade) and the Exhibitor.\n\n1. TERMS AND CONDITIONS\n   - The Exhibitor agrees to comply with all rules and regulations of DITF 2027.\n   - The Exhibitor shall pay all fees before the exhibition.\n   - The Exhibitor shall be responsible for their own booth setup and security.\n\n2. BOOTH ALLOCATION\n   - Booths are allocated on a first-come, first-served basis.\n   - The Exhibitor shall use the allocated booth only for the purpose stated in the application.\n\n3. PAYMENT TERMS\n   - 50% deposit required upon booking.\n   - Full payment required before the exhibition starts.\n   - Late payments may result in cancellation of booking.\n\n4. LIABILITY\n   - TanTrade shall not be liable for any loss or damage to the Exhibitor's property.\n   - The Exhibitor shall be liable for any damage to the exhibition premises.\n\n5. CANCELLATION POLICY\n   - Cancellations made 30 days before the exhibition: 50% refund.\n   - Cancellations made less than 30 days before: no refund.\n\n6. GENERAL\n   - This contract is governed by the laws of Tanzania.\n   - Any disputes shall be resolved through arbitration.\n\nBy signing this contract, the Exhibitor agrees to all terms and conditions stated above.",
                    'file_path' => null,
                    'is_active' => 1,
                    'effective_from' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'version_id' => (string) Str::uuid(),
                    'exhibition_year' => '2027',
                    'document_type' => 'RULES',
                    'version_number' => 'v1.0',
                    'content' => "RULES AND REGULATIONS - DITF 2027\n\n1. Exhibitors must be registered and paid before the exhibition.\n2. Booth setup must be completed before the opening day.\n3. Exhibitors must maintain cleanliness in their booths.\n4. No subletting of booths is allowed.\n5. Exhibitors must comply with all safety regulations.\n6. Exhibitors must respect the rights of other exhibitors.\n7. Any violation may result in expulsion from the exhibition.",
                    'file_path' => null,
                    'is_active' => 1,
                    'effective_from' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'version_id' => (string) Str::uuid(),
                    'exhibition_year' => '2027',
                    'document_type' => 'TERMS',
                    'version_number' => 'v1.0',
                    'content' => "TERMS AND CONDITIONS - DITF 2027\n\n1. Registration fees are non-refundable.\n2. Booth allocation is at the discretion of TanTrade.\n3. Exhibitors must provide their own equipment.\n4. TanTrade reserves the right to change the exhibition dates.\n5. Exhibitors must comply with all tax regulations.\n6. Exhibitors must obtain all necessary permits.",
                    'file_path' => null,
                    'is_active' => 1,
                    'effective_from' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            DB::table('contract_versions')->insert($contracts);

            $this->command->info('✅ Contract versions created:');
            $this->command->info('   - CONTRACT v1.0 (2027)');
            $this->command->info('   - RULES v1.0 (2027)');
            $this->command->info('   - TERMS v1.0 (2027)');
        } else {
            $this->command->info('⚠️  Contract versions already exist');
        }
    }
}