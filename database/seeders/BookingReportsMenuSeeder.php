<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingReportsMenuSeeder extends Seeder
{
    /**
     * Adds the suspended and relocated exhibitor reports under Booking. Gated by
     * transfer-booking, as the pages are.
     *
     * @return void
     */
    public function run()
    {
        $bookingMenuId = '3c01c465-850d-40bc-afec-29f1ec7eba37';

        foreach ([
            '8b2f4c1e-5d6a-4e7b-9c0d-1a2b3c4d5e61' => ['Suspended Exhibitors', 'booking_reports.suspended', 'icon-pause2'],
            '8b2f4c1e-5d6a-4e7b-9c0d-1a2b3c4d5e62' => ['Relocated Exhibitors', 'booking_reports.relocated', 'icon-move'],
        ] as $id => [$name, $route, $icon]) {
            DB::table('level_two_menuses')->updateOrInsert(
                ['level_two_menu_id' => $id],
                [
                    'level_two_common_name' => $name,
                    'level_two_menu_status' => 1,
                    'level_two_icon_name' => $icon,
                    'level_two_menu_link' => $route,
                    'level_two_gate_name' => 'transfer-booking',
                    'upper_level_id' => $bookingMenuId,
                ]
            );
            echo "✓ Menu item '{$name}' added under Booking\n";
        }
    }
}
