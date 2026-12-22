<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "=== 1. AWARDS TABLE COLUMNS ===\n";
foreach (Schema::getColumnListing('awards') as $c) {
    echo "  $c\n";
}

echo "\n=== 2. CERTIFICATE_TEMPLATES TABLE (kama ipo) ===\n";
if (Schema::hasTable('certificate_templates')) {
    foreach (Schema::getColumnListing('certificate_templates') as $c) echo "  $c\n";
} else {
    echo "  ❌ Haipo\n";
}

echo "\n=== 3. ISSUED_CERTIFICATES TABLE ===\n";
if (Schema::hasTable('issued_certificates')) {
    foreach (Schema::getColumnListing('issued_certificates') as $c) echo "  $c\n";
} else {
    echo "  ❌ Haipo\n";
}

echo "\n=== 4. AWARD-PDF-TEMPLATE VIEW (kama ipo) ===\n";
$view = 'resources/views/SAC/certificate/award-pdf-template.blade.php';
if (file_exists($view)) {
    echo "✅ Ipo: $view\n";
    echo "   Size: " . filesize($view) . " bytes\n";
} else {
    echo "❌ Haipo\n";
}

echo "\n=== 5. AWARD DOWNLOAD METHOD ===\n";
$ctrl = 'app/Http/Controllers/SAC/AwardController.php';
$content = file_get_contents($ctrl);
if (preg_match('/public function download[^{]*\{([\s\S]*?)(?=\n    public function |\z)/', $content, $m)) {
    echo "Method download():\n" . substr($m[1], 0, 2000) . "\n";
} else {
    echo "❌ Hakuna download() method kwenye AwardController\n";
    echo "\nMethods zote:\n";
    preg_match_all('/public function (\w+)/', $content, $methods);
    foreach ($methods[1] as $method) echo "  - $method\n";
}

echo "\n=== 6. CERTIFICATE CONTROLLER: download + issue ===\n";
$ctrl2 = 'app/Http/Controllers/SAC/CertificateController.php';
if (file_exists($ctrl2)) {
    $content2 = file_get_contents($ctrl2);
    if (preg_match('/public function download[^{]*\{([\s\S]*?)(?=\n    public function |\z)/', $content2, $m)) {
        echo "CertificateController@download:\n" . substr($m[1], 0, 1500) . "\n";
    }
    if (preg_match('/public function issue[^{]*\{([\s\S]*?)(?=\n    public function |\z)/', $content2, $m)) {
        echo "\nCertificateController@issue:\n" . substr($m[1], 0, 1500) . "\n";
    }
}

echo "\n=== 7. AWARD CREATE VIEW (form fields) ===\n";
$view2 = 'resources/views/SAC/award/create.blade.php';
if (file_exists($view2)) {
    $vcontent = file_get_contents($view2);
    preg_match_all('/name="([^"]+)"/', $vcontent, $fields);
    echo "Form fields:\n";
    foreach (array_unique($fields[1]) as $f) echo "  - $f\n";
} else {
    echo "❌ Haipo: $view2\n";
    echo "Tafuta:\n";
    foreach (glob('resources/views/SAC/award/*.blade.php') as $f) echo "  $f\n";
}

echo "\n=== 8. AWARD MODEL ===\n";
$model = 'app/Models/SAC/Award.php';
if (file_exists($model)) {
    echo "✅ Ipo: $model\n";
    $mcontent = file_get_contents($model);
    echo "Content:\n" . substr($mcontent, 0, 1500) . "\n";
}