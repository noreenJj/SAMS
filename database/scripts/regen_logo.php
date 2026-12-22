<?php
require __DIR__ . '/../../vendor/autoload.php';
if (!class_exists('FPDF')) {
    $f = __DIR__ . '/../../vendor/setasign/fpdf/fpdf.php';
    if (file_exists($f)) require_once $f;
}
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cert = DB::table('issued_certificates')->where('certificate_number', 'CERT-2026-0001')->first();
$service = app(App\Services\CertificateGeneratorService::class);
$result = $service->generate($cert->certificate_id);
echo "Generated: " . ($result ?: 'FAILED') . "\n";
