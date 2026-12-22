<?php
require __DIR__ . '/../../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'Helvetica');
$options->setChroot(__DIR__ . '/../..');
$dompdf = new Dompdf($options);

// Helper: base64 encode image
function imgDataUri($path) {
    if (!file_exists($path)) return null;
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : 'image/png';
    $data = file_get_contents($path);
    if (!$data) return null;
    return 'data:' . $mime . ';base64,' . base64_encode($data);
}

// Look for both .jpg and .png
$imagesDir = __DIR__ . '/../../public/images';
$tantradePath = null;
$coatPath = null;

foreach (['tantrade-logo.jpg', 'tantrade-logo.png', 'tantrade-logo.jpeg'] as $f) {
    if (file_exists($imagesDir . '/' . $f)) { $tantradePath = $imagesDir . '/' . $f; break; }
}
foreach (['tanzania-coat-of-arms.jpg', 'tanzania-coat-of-arms.png', 'tanzania-coat-of-arms.jpeg'] as $f) {
    if (file_exists($imagesDir . '/' . $f)) { $coatPath = $imagesDir . '/' . $f; break; }
}

$tantradeUri = $tantradePath ? imgDataUri($tantradePath) : null;
$coatUri     = $coatPath ? imgDataUri($coatPath) : null;

$hasTantrade = $tantradeUri !== null;
$hasCoat     = $coatUri !== null;

// Build image HTML
$leftHtml = $hasCoat
    ? '<img src="' . $coatUri . '" style="width:20mm; height:auto; display:block; margin:0 auto;">'
    : '<div style="width:20mm; height:20mm; border:1px dashed #fff; color:#fff; font-size:6pt; text-align:center; line-height:20mm;">COAT<br>OF ARMS</div>';

$rightHtml = $hasTantrade
    ? '<img src="' . $tantradeUri . '" style="width:32mm; height:auto; display:block; margin:0 auto;">'
    : '<div style="width:32mm; height:14mm; border:1px dashed #fff; color:#fff; font-size:7pt; text-align:center; line-height:14mm;">TANTRADE<br>LOGO</div>';

$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    @page { size: A4 landscape; margin: 0; }
    * { box-sizing: border-box; }
    body {
        margin: 0; padding: 0;
        font-family: Helvetica, Arial, sans-serif;
        width: 297mm; height: 210mm;
        position: relative;
        background: #fdfbf2;
    }
    .header {
        position: absolute; top:0; left:0;
        width: 297mm; height: 30mm;
        background: #1e3a8a; color: #fff;
    }
    .header-left {
        position: absolute; top: 5mm; left: 10mm;
        width: 25mm; height: 20mm;
        background: rgba(255,255,255,0.92);
        border-radius: 2mm;
        padding: 1mm;
    }
    .header-center {
        position: absolute; top: 0; left: 40mm;
        width: 217mm; height: 30mm;
        text-align: center; padding-top: 5mm;
    }
    .header-center .brand {
        font-size: 22pt; font-weight: bold; color: #fff;
        letter-spacing: 1.5pt;
    }
    .header-center .subheader {
        font-size: 9pt; color: #fff;
        letter-spacing: 0.5pt; margin-top: 1mm;
    }
    .header-right {
        position: absolute; top: 6mm; right: 10mm;
        width: 35mm; height: 18mm; text-align: center;
        background: rgba(255,255,255,0.92);
        border-radius: 2mm;
        padding: 1mm;
    }
    .gold-divider {
        position: absolute; top: 30mm; left: 0;
        width: 297mm; border-top: 1.5pt solid #c9a227;
    }
    .title {
        position: absolute; top: 36mm; left: 20mm; width: 257mm;
        text-align: center; font-size: 26pt; font-weight: bold;
        color: #1e3a8a; letter-spacing: 1pt;
    }
    .certify-text {
        position: absolute; top: 56mm; left: 20mm; width: 257mm;
        text-align: center; font-size: 13pt; font-style: italic; color: #505050;
    }
    .name-line {
        position: absolute; top: 75mm; left: 60mm; width: 177mm;
        border-top: 0.4pt solid #1e3a8a;
    }
    .participated-text {
        position: absolute; top: 100mm; left: 20mm; width: 257mm;
        text-align: center; font-size: 13pt; font-style: italic; color: #505050;
    }
    .event-line {
        position: absolute; top: 122mm; left: 60mm; width: 177mm;
        border-top: 0.4pt solid #1e3a8a;
    }
    .qr-box {
        position: absolute; top: 148mm; left: 24mm; width: 40mm; height: 40mm;
        border: 0.3pt solid #b4b4b4;
    }
    .qr-label {
        position: absolute; top: 189mm; left: 24mm; width: 40mm;
        text-align: center; font-size: 7pt; color: #969696;
    }
    .footer {
        position: absolute; top: 192mm; left: 20mm; width: 257mm;
        text-align: center; font-size: 7pt; color: #787878;
    }
    .vline1 { position: absolute; top:157mm; left:70mm; width:80mm; border-top:0.3pt solid #787878; }
    .vline2 { position: absolute; top:171mm; left:70mm; width:80mm; border-top:0.3pt solid #787878; }
    .vline3 { position: absolute; top:185mm; left:70mm; width:80mm; border-top:0.3pt solid #787878; }
    .sig-label {
        position: absolute; top:162mm; left:180mm; width:80mm;
        font-size:8pt; color:#787878;
    }
    .sig-line {
        position: absolute; top:172mm; left:180mm; width:80mm;
        border-top:0.3pt solid #787878;
    }
    .sig-role {
        position: absolute; top:174mm; left:180mm; width:80mm;
        font-size:7pt; font-style:italic; color:#787878;
    }
</style>
</head>
<body>
    <div class="header">
        <div class="header-left">{$leftHtml}</div>
        <div class="header-center">
            <div class="brand">TANTRADE</div>
            <div class="subheader">DAR ES SALAAM INTERNATIONAL TRADE FAIR (DITF)</div>
        </div>
        <div class="header-right">{$rightHtml}</div>
    </div>
    <div class="gold-divider"></div>
    <div class="title">CERTIFICATE OF PARTICIPATION</div>
    <div class="certify-text">This is to certify that</div>
    <div class="name-line"></div>
    <div class="participated-text">has successfully participated in</div>
    <div class="event-line"></div>
    <div class="qr-box"></div>
    <div class="qr-label">Scan to verify</div>
    <div class="vline1"></div>
    <div class="vline2"></div>
    <div class="vline3"></div>
    <div class="sig-label">Signed</div>
    <div class="sig-line"></div>
    <div class="sig-role">Director General, TanTrade</div>
    <div class="footer">Issued by SAMS - TanTrade, Sabasaba Grounds, Dar es Salaam, Tanzania</div>
</body>
</html>
HTML;

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$outputDir = __DIR__ . '/../../storage/app/templates';
if (!is_dir($outputDir)) { mkdir($outputDir, 0775, true); }
$outputPath = $outputDir . '/ditf-2026-participation-template.pdf';
file_put_contents($outputPath, $dompdf->output());

echo "Generated: {$outputPath}\n";
echo "Size: " . filesize($outputPath) . " bytes\n";
echo "TANTRADE URI: " . ($hasTantrade ? 'YES (' . strlen($tantradeUri) . ' chars)' : 'NO') . "\n";
echo "Coat URI:     " . ($hasCoat ? 'YES (' . strlen($coatUri) . ' chars)' : 'NO') . "\n";