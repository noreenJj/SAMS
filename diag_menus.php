<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Routes zote
$routeNames = [];
$routeUris = [];
foreach (Route::getRoutes() as $route) {
    if ($route->getName()) {
        $routeNames[$route->getName()] = $route->uri();
    }
    $routeUris[ltrim($route->uri(), '/')] = $route->getName() ?: '(unnamed)';
}

echo "=== SCOPE ===\n";
echo "Routes zote: " . count($routeUris) . "\n";
echo "Route names: " . count($routeNames) . "\n\n";

// level_two_menuses
$menus = DB::table('level_two_menuses')->where('level_two_menu_status', 1)->get();
echo "level_two_menuses (active): " . count($menus) . "\n\n";

$working = [];
$broken = [];
$anchor = [];

foreach ($menus as $m) {
    $link = trim($m->level_two_menu_link ?? '');
    if (!$link || $link === '#') {
        $anchor[] = $m->level_two_common_name;
        continue;
    }
    $checkUri = ltrim($link, '/');
    if (isset($routeNames[$link]) || isset($routeUris[$checkUri])) {
        $working[] = $m->level_two_common_name . ' => ' . $link;
    } else {
        $broken[] = ['name' => $m->level_two_common_name, 'link' => $link];
    }
}

echo "✅ WORKING: " . count($working) . "\n";
echo "🔴 BROKEN: " . count($broken) . "\n";
echo "⏭️  ANCHOR/null: " . count($anchor) . "\n\n";

echo "=== BROKEN MENUS ===\n";
foreach ($broken as $b) {
    printf("  %-45s => %s\n", $b['name'], $b['link']);
}

echo "\n=== WORKING MENUS (5 sample) ===\n";
foreach (array_slice($working, 0, 5) as $w) {
    echo "  $w\n";
}