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

        // The tables and their data are kept on purpose. booking_movements is still used by holds,
        // releases and transfers. Drop unused tables separately, after a backup.
    }

    public function down(): void
    {
        // Menu records are not restored automatically.
    }
};
