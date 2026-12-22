<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

echo "=== level_two_menuses zenye 'pending' ===\n";
foreach (DB::table('level_two_menuses')->where('level_two_menu_link', 'like', '%pending%')->get() as $m) {
    echo "  {$m->level_two_common_name} => {$m->level_two_menu_link}\n";
}

echo "\n=== level_one_menuses zenye 'pending' ===\n";
foreach (DB::table('level_one_menuses')->where('level_one_menu_link', 'like', '%pending%')->get() as $m) {
    echo "  {$m->level_one_common_name} => {$m->level_one_menu_link}\n";
}