<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

$routeNames = [];
foreach (Route::getRoutes() as $route) {
    if ($route->getName()) $routeNames[$route->getName()] = $route->uri();
}

// Broken menus (from Script #1)
$menus = DB::table('level_two_menuses')->where('level_two_menu_status', 1)->get();
$broken = [];
foreach ($menus as $m) {
    $link = trim($m->level_two_menu_link ?? '');
    if (!$link || $link === '#') continue;
    $checkUri = ltrim($link, '/');
    if (isset($routeNames[$link])) continue;
    $broken[] = $m;
}

echo "=== SUGGESTIONS kwa Broken Menus ===\n\n";
foreach ($broken as $m) {
    $link = strtolower(str_replace([' ', '_', '-'], '.', $m->level_two_menu_link));
    $matches = [];
    foreach ($routeNames as $name => $uri) {
        if (stripos($name, $link) !== false || stripos($link, $name) !== false) {
            $matches[] = "$name → /$uri";
        }
    }
    
    echo "Menu: {$m->level_two_common_name}\n";
    echo "  Link: {$m->level_two_menu_link}\n";
    echo "  Suggestions:\n";
    if (empty($matches)) {
        echo "    ⚠ Hakuna route inayofanana\n";
    } else {
        foreach (array_slice($matches, 0, 3) as $s) echo "    - $s\n";
    }
    echo "\n";
}