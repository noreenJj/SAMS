<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpaceOccupancyMenuSeeder extends Seeder
{
    /**
     * Adds "Space Occupancy" under Booking. Gated by transfer-booking, as the page is.
     *
     * @return void
     */
    public function run()
    {
        $bookingMenuId = '3c01c465-850d-40bc-afec-29f1ec7eba37';

        DB::table('level_two_menuses')->updateOrInsert(
            ['level_two_menu_id' => '6e0a1c52-3f7b-4d19-9a84-2b7c5e1f0d36'],
            [
                'level_two_common_name' => 'Space Occupancy',
                'level_two_menu_status' => 1,
                'level_two_icon_name' => 'icon-grid6',
                'level_two_menu_link' => 'space_occupancy',
                'level_two_gate_name' => 'transfer-booking',
                'upper_level_id' => $bookingMenuId,
            ]
        );

        echo "✓ Menu item 'Space Occupancy' added under Booking\n";
    }
}
