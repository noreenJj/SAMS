<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TAFUTA 'award.download' KWENYE FILES ZOTE ZA ROUTES ===\n\n";

$routeFiles = glob('routes/*.php');
foreach ($routeFiles as $file) {
    $content = file_get_contents($file);
    if (stripos($content, 'award.download') !== false || 
        (stripos($content, 'award') !== false && stripos($content, 'download') !== false)) {
        echo "FILE: $file\n";
        $lines = explode("\n", $content);
        foreach ($lines as $i => $line) {
            if (stripos($line, 'award') !== false && stripos($line, 'download') !== false) {
                echo "  Line " . ($i+1) . ": " . trim($line) . "\n";
                // Print context
                for ($j = max(0, $i-2); $j <= min(count($lines)-1, $i+2); $j++) {
                    if ($j != $i) echo "    ctx " . ($j+1) . ": " . trim($lines[$j]) . "\n";
                }
                echo "\n";
            }
        }
    }
}

echo "\n=== ROUTE CACHE / COMPILED FILES ===\n";
$cached = glob('bootstrap/cache/routes*.php');
foreach ($cached as $f) echo "  $f\n";
if (empty($cached)) echo "  (hakuna route cache)\n";