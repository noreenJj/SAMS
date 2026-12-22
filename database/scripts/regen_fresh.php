<?php
require __DIR__ . '/../../vendor/autoload.php';
if (!class_exists('FPDF')) { require_once __DIR__ . '/../../vendor/setasign/fpdf/fpdf.php'; }
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cert = DB::table('issued_certificates')->where('certificate_number', 'CERT-2026-0001')->first();
$service = app(App\Services\CertificateGeneratorService::class);
$result = $service->generate($cert->certificate_id);
echo "Generated: " . ($result ?: 'FAILED') . "\n";

$fresh = DB::table('issued_certificates')->where('certificate_id', $cert->certificate_id)->first();
echo "file_path: " . ($fresh->file_path ?: 'NULL') . "\n";
$abs = public_path($fresh->file_path);
echo "abs: $abs\n";
echo "exists: " . (file_exists($abs) ? 'YES' : 'NO') . "\n";
if (file_exists($abs)) {
    echo "size: " . filesize($abs) . " bytes\n";
    
    // Check for TANTRADE branding
    $bytes = file_get_contents($abs);
    if (strpos($bytes, 'TANTRADE') !== false || strpos($bytes, 'Tanzania') !== false) {
        echo "✓ Contains TANTRADE branding\n";
    }
}
