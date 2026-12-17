<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== 1. AWARD-PDF-TEMPLATE CONTENTS ===\n";
$view = 'resources/views/SAC/certificate/award-pdf-template.blade.php';
if (file_exists($view)) {
    echo file_get_contents($view) . "\n";
}

echo "\n=== 2. CERTIFICATE SERVICE METHODS ===\n";
$service = 'app/Services/CertificateService.php';
$altService = 'app/Services/SAC/CertificateService.php';
$found = null;
foreach ([$service, $altService] as $s) {
    if (file_exists($s)) { $found = $s; break; }
}
if ($found) {
    echo "File: $found\n\n";
    $content = file_get_contents($found);
    preg_match_all('/public function (\w+)\s*\(([^)]*)\)/', $content, $m, PREG_SET_ORDER);
    foreach ($m as $match) {
        echo "  - {$match[1]}({$match[2]})\n";
    }
    echo "\n--- generate() method (kama ipo) ---\n";
    if (preg_match('/public function generate[^{]*\{([\s\S]*?)(?=\n    public function |\z)/', $content, $gen)) {
        echo substr($gen[1], 0, 1500) . "\n";
    }
} else {
    echo "❌ CertificateService haipo. Tafuta:\n";
    foreach (glob('app/Services/**/*.php') as $f) {
        if (stripos($f, 'cert') !== false) echo "  $f\n";
    }
}

echo "\n=== 3. AWARD DOWNLOAD ROUTE (definition) ===\n";
$routes = file_get_contents('routes/web.php');
if (preg_match("/award\.download['\"].*?;/s", $routes, $m)) {
    echo $m[0] . "\n";
}
preg_match_all("/Route::[^;]*award[^;]*;/i", $routes, $matches);
foreach ($matches[0] as $route) {
    if (stripos($route, 'download') !== false) echo "  $route\n";
}

echo "\n=== 4. FPDI / Imagick availability ===\n";
echo "  FPDI: " . (class_exists('setasign\Fpdi\Fpdi') || class_exists('FPDI') ? "✅" : "❌") . "\n";
echo "  Imagick: " . (class_exists('Imagick') ? "✅" : "❌") . "\n";
echo "  GD: " . (extension_loaded('gd') ? "✅" : "❌") . "\n";
echo "  DomPDF: " . (class_exists('Barryvdh\DomPDF\Facade\Pdf') || class_exists('Barryvdh\DomPDF\Facade') ? "✅" : "❌") . "\n";

echo "\n=== 5. CAN VIEW CERTIFICATES (time window) ===\n";
$ctrl = file_get_contents('app/Http/Controllers/SAC/CertificateController.php');
if (preg_match('/function canViewCertificates[^{]*\{([\s\S]*?)(?=\n    (public|protected|private) function |\z)/', $ctrl, $cv)) {
    echo substr($cv[1], 0, 800) . "\n";
}