<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\File;

echo "=== 1. FILE HALISI ZIPO WAPI ===\n";
$paths = [
    'public/awards/templates',
    'public/awards',
    'storage/app/public/awards/templates',
    'public/storage',
];
foreach ($paths as $p) {
    echo "  $p: " . (file_exists($p) ? "✅ ipo" : "❌ haipo") . "\n";
    if (file_exists($p) && is_dir($p)) {
        $files = glob($p . '/*');
        echo "    files: " . count($files) . "\n";
        foreach (array_slice($files, 0, 3) as $f) {
            echo "      - " . basename($f) . "\n";
        }
    }
}

echo "\n=== 2. STORAGE SYMLINK ===\n";
if (is_link(public_path('storage'))) {
    echo "  Symlink: " . readlink(public_path('storage')) . "\n";
} else {
    echo "  ❌ public/storage SIO symlink (au haipo)\n";
}

echo "\n=== 3. AWARD SHOW VIEW (link generation) ===\n";
$viewPath = 'resources/views/SAC/award/show.blade.php';
if (file_exists($viewPath)) {
    $content = file_get_contents($viewPath);
    echo "  Size: " . strlen($content) . " bytes\n";
    // Tafuta storage/awards
    preg_match_all('/[^\'"\s]*storage\/awards[^\'"\s]*/', $content, $m);
    if (!empty($m[0])) {
        echo "  Links zinazotumia 'storage/awards':\n";
        foreach (array_unique($m[0]) as $link) echo "    $link\n";
    }
    // Tafuta certificate_path references
    preg_match_all('/[^\n]*(certificate_path|award_photo_path)[^\n]*/', $content, $m2);
    if (!empty($m2[0])) {
        echo "\n  References za paths:\n";
        foreach (array_unique($m2[0]) as $ref) echo "    " . trim($ref) . "\n";
    }
} else {
    echo "  ❌ Haipo: $viewPath\n";
    foreach (glob('resources/views/SAC/award/*.blade.php') as $f) echo "    $f\n";
}