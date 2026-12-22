<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/../../vendor/autoload.php';

// FPDF lazy load
if (!class_exists('FPDF')) {
    $fpdfCandidates = [
        __DIR__ . '/../../vendor/setasign/fpdf/fpdf.php',
        __DIR__ . '/../../vendor/setasign/fpdf/fpdf.php',
    ];
    $loaded = false;
    foreach ($fpdfCandidates as $f) {
        if (file_exists($f)) { require_once $f; $loaded = true; break; }
    }
    if (!$loaded) {
        die("❌ FPDF haipatikani. Run: composer require setasign/fpdf\n");
    }
}

$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use setasign\Fpdi\Fpdi;

$templatePath = __DIR__ . '/../../storage/app/public/certificate_templates/2026/11/ditf-2026-participation-template.pdf';
$outputPath   = __DIR__ . '/../../storage/app/templates/live-example-certificate.pdf';

if (!file_exists($templatePath)) { die("Template haipo: $templatePath\n"); }

// Sample data
$companyName      = 'TANZANIA MANUFACTURERS LTD';
$tinNumber        = '123-456-789';
$eventName        = '46th DAR ES SALAAM INTERNATIONAL TRADE FAIR 2026';
$eventDates       = '28 June 2026 - 13 July 2026';
$verificationCode = 'ABC12XYZ34';
$verificationUrl  = 'https://tradefair.tantrade.go.tz/sac/certificate/verify/' . $verificationCode;
$issueDate        = date('d M Y');

// ============ QR GENERATION ============
function generateQrPng($data, $size = 300) {
    $log = [];

    // 1. App\Services\QrCodeGenerator
    if (class_exists('App\Services\QrCodeGenerator')) {
        try {
            $gen = app(\App\Services\QrCodeGenerator::class);
            $tmp = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
            $gen->savePng($data, $tmp, $size, 2);
            if (file_exists($tmp) && filesize($tmp) > 100) {
                $png = file_get_contents($tmp); @unlink($tmp);
                return ['png' => $png, 'method' => 'QrCodeGenerator', 'log' => $log];
            }
            @unlink($tmp);
            $log[] = 'QrCodeGenerator: empty file';
        } catch (\Throwable $e) { $log[] = 'QrCodeGenerator: ' . $e->getMessage(); }
    } else { $log[] = 'QrCodeGenerator: class haipo'; }

    // 2. endroid v5 (GD)
    if (class_exists('Endroid\QrCode\Builder\Builder') && class_exists('Endroid\QrCode\Writer\PngWriter')) {
        try {
            $result = (new \Endroid\QrCode\Builder\Builder())
                ->writer(new \Endroid\QrCode\Writer\PngWriter())
                ->data($data)
                ->size($size)
                ->margin(5)
                ->build();
            $png = $result->getString();
            if ($png && strlen($png) > 100) {
                return ['png' => $png, 'method' => 'endroid v5', 'log' => $log];
            }
            $log[] = 'endroid v5: empty';
        } catch (\Throwable $e) { $log[] = 'endroid v5: ' . $e->getMessage(); }
    }

    // 3. endroid v4 API
    if (class_exists('Endroid\QrCode\QrCode') && class_exists('Endroid\QrCode\Writer\PngWriter')) {
        try {
            $qr = new \Endroid\QrCode\QrCode($data);
            if (method_exists($qr, 'setSize')) $qr->setSize($size);
            $png = (new \Endroid\QrCode\Writer\PngWriter())->write($qr)->getString();
            if ($png && strlen($png) > 100) {
                return ['png' => $png, 'method' => 'endroid v4', 'log' => $log];
            }
            $log[] = 'endroid v4: empty';
        } catch (\Throwable $e) { $log[] = 'endroid v4: ' . $e->getMessage(); }
    }

    // 4. simple-qrcode PNG (imagick)
    if (extension_loaded('imagick') && class_exists('SimpleSoftwareIO\QrCode\Facades\QrCode')) {
        try {
            $png = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                ->size($size)->margin(1)->errorCorrection('H')->generate($data);
            if ($png && strlen($png) > 100) {
                return ['png' => $png, 'method' => 'simple-qrcode+imagick', 'log' => $log];
            }
            $log[] = 'simple-qrcode PNG: empty';
        } catch (\Throwable $e) { $log[] = 'simple-qrcode: ' . $e->getMessage(); }
    }

    return ['png' => null, 'log' => $log];
}

echo "=== QR ===\n";
$qr = generateQrPng($verificationUrl, 300);
if ($qr['png']) {
    echo "✓ QR: {$qr['method']} (" . strlen($qr['png']) . " bytes)\n";
} else {
    echo "✗ QR FAILED:\n";
    foreach ($qr['log'] as $l) echo "   - $l\n";
}

// ============ FPDI OVERLAY ============
$pdf = new Fpdi('L', 'mm', 'A4');
$pdf->setSourceFile($templatePath);
$templateId = $pdf->importPage(1);
$size = $pdf->getTemplateSize($templateId);
$pdf->AddPage($size['orientation'] ?? 'L', [$size['width'], $size['height']]);
$pdf->useTemplate($templateId);
$pageWidth = $size['width'];

// Company
$pdf->SetTextColor(15, 23, 42); $pdf->SetFont('Helvetica', 'B', 24);
$pdf->SetXY(0, 62); $pdf->Cell($pageWidth, 12, $companyName, 0, 0, 'C');

// TIN
$pdf->SetTextColor(120, 120, 120); $pdf->SetFont('Helvetica', '', 10);
$pdf->SetXY(0, 78); $pdf->Cell($pageWidth, 6, 'TIN: ' . $tinNumber, 0, 0, 'C');

// Event
$pdf->SetTextColor(15, 58, 128); $pdf->SetFont('Helvetica', 'B', 18);
$pdf->SetXY(0, 108); $pdf->Cell($pageWidth, 10, $eventName, 0, 0, 'C');

// Dates
$pdf->SetTextColor(80, 80, 80); $pdf->SetFont('Helvetica', '', 11);
$pdf->SetXY(0, 123); $pdf->Cell($pageWidth, 6, $eventDates, 0, 0, 'C');

// ============ VERIFY BLOCK — LABEL + VALUE SAME LINE, ABOVE EACH LINE ============
// Row 1 (line at y=157): "Verification Code: ABC12XYZ34"
$pdf->SetXY(70, 150);
$pdf->SetFont('Helvetica', '', 8); $pdf->SetTextColor(120, 120, 120);
$w = $pdf->GetStringWidth('Verification Code: ');
$pdf->Cell($w, 5, 'Verification Code: ', 0, 0, 'L');
$pdf->SetFont('Courier', 'B', 10); $pdf->SetTextColor(30, 58, 138);
$pdf->Cell(40, 5, $verificationCode, 0, 0, 'L');

// Row 2 (line at y=171): "Issued on: 10 Nov 2026"
$pdf->SetXY(70, 164);
$pdf->SetFont('Helvetica', '', 8); $pdf->SetTextColor(120, 120, 120);
$w = $pdf->GetStringWidth('Issued on: ');
$pdf->Cell($w, 5, 'Issued on: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 10); $pdf->SetTextColor(80, 80, 80);
$pdf->Cell(40, 5, $issueDate, 0, 0, 'L');

// Row 3 (line at y=185): "Verify at: https://..."
$pdf->SetXY(70, 178);
$pdf->SetFont('Helvetica', '', 8); $pdf->SetTextColor(120, 120, 120);
$w = $pdf->GetStringWidth('Verify at: ');
$pdf->Cell($w, 5, 'Verify at: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 7); $pdf->SetTextColor(30, 58, 138);
$pdf->Cell(80, 5, $verificationUrl, 0, 0, 'L');

// ============ QR IMAGE ============
if ($qr['png']) {
    $tmp = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
    file_put_contents($tmp, $qr['png']);
    $pdf->Image($tmp, 25, 149, 38, 38, 'PNG');
    @unlink($tmp);
    echo "✓ QR imewekwa PDF\n";
}

$pdf->Output('F', $outputPath);
echo "\n✓ Generated: $outputPath\n";
echo "  Size: " . filesize($outputPath) . " bytes\n";