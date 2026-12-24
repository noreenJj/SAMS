<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $menuId = '22222222-2222-2222-2222-222222222222';

        if (Schema::hasTable('level_two_menuses')) {
            DB::table('level_two_menuses')->where('upper_level_id', $menuId)->delete();
            DB::table('level_two_menuses')
                ->whereIn('level_two_menu_link', ['map.index', 'map.search', 'map.qrcode'])
                ->delete();
        }

        if (Schema::hasTable('level_one_menuses')) {
            DB::table('level_one_menuses')
                ->where('level_one_menu_id', $menuId)
                ->orWhere('level_one_common_name', 'SAC Map & Search')
                ->delete();
        }

        // map_waypoints, map_routes and the booth map columns are kept: the Map Editor uses them.
    }

    public function down(): void
    {
        // Menu records are not restored automatically.
    }
};
