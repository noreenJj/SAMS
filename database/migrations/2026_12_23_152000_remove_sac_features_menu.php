<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $menuId = '33333333-3333-3333-3333-333333333333';

        if (Schema::hasTable('level_two_menuses')) {
            DB::table('level_two_menuses')->where('upper_level_id', $menuId)->delete();
        }

        if (Schema::hasTable('level_one_menuses')) {
            DB::table('level_one_menuses')
                ->where('level_one_menu_id', $menuId)
                ->orWhere('level_one_common_name', 'SAC Features')
                ->delete();
        }

        $tables = [
            'discount_documents',
            'discount_requests',
            'suspension_documents',
            'participant_suspensions',
            'issued_certificates',
            'certificate_templates',
            'awards',
            'awardcategories',
            'withholding_tax_rules',
            'contract_signatures',
            'contract_versions',
            'booking_movements',
            'penalties',
            'rules_acceptances',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        // SAC Features tables and menu records are not restored automatically.
    }
};
