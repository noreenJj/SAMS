<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$file = 'app/Http/Controllers/SAC/CertificateController.php';
$content = file_get_contents($file);

// Pata downloadAward() method
if (preg_match('/public function downloadAward\s*\([^)]*\)\s*\{([\s\S]*?)(?=\n    (public|protected|private) function |\z)/', $content, $m)) {
    echo "=== CertificateController@downloadAward() ===\n";
    echo $m[1] . "\n";
} else {
    echo "❌ downloadAward() haipo kwenye CertificateController\n";
    // Onyesha methods zote
    preg_match_all('/public function (\w+)/', $content, $methods);
    echo "\nMethods zote:\n";
    foreach ($methods[1] as $meth) echo "  - $meth\n";
}