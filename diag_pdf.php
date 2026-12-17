<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// Chukua award moja
$award = DB::table('awards')->where('companyID', '001ae818-0344-4f58-b0ad-de02b50aec6e')->first();
echo "Award ID: {$award->award_id}\n";
echo "certificate_path: {$award->certificate_path}\n";

$path = public_path($award->certificate_path);
echo "Full path: $path\n";
echo "File exists: " . (file_exists($path) ? 'YES' : 'NO') . "\n";
echo "File size: " . filesize($path) . " bytes\n";
echo "First 4 bytes: " . bin2hex(substr(file_get_contents($path), 0, 4)) . "\n";

// Test DomPDF
echo "\n=== TEST DOMPDF ===\n";
$pdfClass = class_exists('Barryvdh\DomPDF\Facade\Pdf')
    ? 'Barryvdh\DomPDF\Facade\Pdf'
    : 'Barryvdh\DomPDF\Facade';

echo "PDF Class: $pdfClass\n";

try {
    $html = '<html><body><h1>Test PDF</h1></body></html>';
    $pdf = $pdfClass::loadHTML($html);
    $output = $pdf->output();
    echo "Simple HTML → PDF size: " . strlen($output) . " bytes\n";
    echo "First 4 bytes: " . bin2hex(substr($output, 0, 4)) . "\n";
    echo "Is PDF: " . (substr($output, 0, 4) === '%PDF' ? '✅' : '❌') . "\n";
} catch (\Throwable $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

// Test with image
echo "\n=== TEST WITH IMAGE ===\n";
try {
    $imgData = base64_encode(file_get_contents($path));
    $html = '<html><body><img src="data:image/png;base64,' . $imgData . '" style="width:100%;"></body></html>';
    $pdf = $pdfClass::loadHTML($html);
    $output = $pdf->output();
    echo "Image → PDF size: " . strlen($output) . " bytes\n";
    echo "First 4 bytes: " . bin2hex(substr($output, 0, 4)) . "\n";
    echo "Is PDF: " . (substr($output, 0, 4) === '%PDF' ? '✅' : '❌') . "\n";
} catch (\Throwable $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

// Test with file path (original method)
echo "\n=== TEST WITH FILE PATH (original method) ===\n";
try {
    $html = '<html><body><img src="' . $path . '" style="width:100%;"></body></html>';
    $pdf = $pdfClass::loadHTML($html);
    $output = $pdf->output();
    echo "File path → PDF size: " . strlen($output) . " bytes\n";
    echo "First 4 bytes: " . bin2hex(substr($output, 0, 4)) . "\n";
    echo "Is PDF: " . (substr($output, 0, 4) === '%PDF' ? '✅' : '❌') . "\n";
} catch (\Throwable $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}