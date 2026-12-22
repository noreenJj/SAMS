<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

echo "=== 1. ROUTES ZINAZOHUSIANA NA AWARDS ===\n";
foreach (Route::getRoutes() as $r) {
    if (stripos($r->uri(), 'award') !== false || stripos($r->getName() ?? '', 'award') !== false) {
        echo "  {$r->methods()[0]}  {$r->uri()}  => " . ($r->getName() ?? '—') . "\n";
    }
}

echo "\n=== 2. ROUTES ZINAZOHUSIANA NA CERTIFICATES ===\n";
foreach (Route::getRoutes() as $r) {
    if (stripos($r->uri(), 'certificate') !== false) {
        echo "  {$r->methods()[0]}  {$r->uri()}  => " . ($r->getName() ?? '—') . "\n";
    }
}

echo "\n=== 3. ROUTE SPECIFIC: sac/certificate/my-awards ===\n";
$exists = false;
foreach (Route::getRoutes() as $r) {
    if (strpos($r->uri(), 'sac/certificate') !== false) {
        echo "  {$r->methods()[0]}  {$r->uri()}  => " . ($r->getName() ?? '—') . "\n";
        $exists = true;
    }
}
if (!$exists) echo "  ❌ Hakuna route yoyote ya sac/certificate/*\n";

echo "\n=== 4. CONTROLLERS ZINAZOHUSIANA ===\n";
foreach (glob('app/Http/Controllers/SAC/*.php') as $f) {
    echo "  " . basename($f) . "\n";
}
foreach (glob('app/Http/Controllers/*Cert*.php') as $f) {
    echo "  " . basename($f) . "\n";
}
foreach (glob('app/Http/Controllers/**/*Cert*.php') as $f) {
    echo "  " . basename($f) . "\n";
}

echo "\n=== 5. VIEWS ZINAZOHUSIANA ===\n";
$views = shell_exec('dir /s /b resources\views\*award* resources\views\*cert* 2>nul');
echo $views ?: "  Hakuna\n";

echo "\n=== 6. TABLES ZINAZOHUSIANA ===\n";
foreach (['awards', 'participant_awards', 'issued_certificates', 'certificates'] as $t) {
    echo "  $t: " . (Schema::hasTable($t) ? "✅ ipo" : "❌ haipo") . "\n";
}

echo "\n=== 7. AWARDS TABLE COLUMNS (kama ipo) ===\n";
if (Schema::hasTable('awards')) {
    foreach (Schema::getColumnListing('awards') as $c) echo "  $c\n";
}
if (Schema::hasTable('participant_awards')) {
    echo "\n  participant_awards columns:\n";
    foreach (Schema::getColumnListing('participant_awards') as $c) echo "    $c\n";
}

echo "\n=== 8. SIDEBAR LINK ===\n";
$sidebar = 'resources/views/layouts/sidebar.blade.php';
if (file_exists($sidebar)) {
    $c = file_get_contents($sidebar);
    preg_match_all('/href="[^"]*award[^"]*"|href="[^"]*certificate[^"]*"/i', $c, $m);
    foreach ($m[0] as $link) echo "  $link\n";
}