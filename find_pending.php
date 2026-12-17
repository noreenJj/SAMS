<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Search pending_bookings kwenye DB ===\n\n";

// Search kwenye level_two_menuses
echo "--- level_two_menuses (menu_link) ---\n";
foreach (DB::table('level_two_menuses')->where('level_two_menu_link', 'like', '%pending%')->get() as $m) {
    echo json_encode($m) . "\n";
}

// Search kwenye menuses (legacy)
echo "\n--- menuses (resource_name) ---\n";
foreach (DB::table('menuses')->where('resource_name', 'like', '%booking%')->orWhere('gate_name', 'like', '%pending%')->get() as $m) {
    echo json_encode($m) . "\n";
}

// Search kwenye level_one_menuses
echo "\n--- level_one_menuses (link) ---\n";
foreach (DB::table('level_one_menuses')->where('level_one_menu_link', 'like', '%pending%')->get() as $m) {
    echo json_encode($m) . "\n";
}