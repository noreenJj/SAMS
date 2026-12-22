<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Unda certificate template ya kisasa (PNG, 1600x1131 — A4 landscape 150dpi)
$w = 1600;
$h = 1131;

$img = imagecreatetruecolor($w, $h);

// Colors
$white = imagecolorallocate($img, 255, 255, 255);
$navy = imagecolorallocate($img, 30, 60, 114);
$gold = imagecolorallocate($img, 201, 162, 39);
$goldLight = imagecolorallocate($img, 255, 215, 0);
$gray = imagecolorallocate($img, 120, 120, 120);
$lightBlue = imagecolorallocate($img, 240, 249, 255);

// Background
imagefill($img, 0, 0, $white);

// Border ya nje (gold, thick)
imagesetthickness($img, 12);
imagerectangle($img, 40, 40, $w - 40, $h - 40, $gold);
imagesetthickness($img, 4);
imagerectangle($img, 70, 70, $w - 70, $h - 70, $navy);

// Top decorative band
imagefilledrectangle($img, 70, 70, $w - 70, 180, $navy);
imagefilledrectangle($img, 70, 180, $w - 70, 190, $gold);

// Corner decorations (gold circles)
imagefilledellipse($img, 100, 100, 80, 80, $gold);
imagefilledellipse($img, $w - 100, 100, 80, 80, $gold);
imagefilledellipse($img, 100, $h - 100, 80, 80, $gold);
imagefilledellipse($img, $w - 100, $h - 100, 80, 80, $gold);

// Try to load fonts
$fontsDir = public_path('fonts');
@mkdir($fontsDir, 0755, true);

$fontBold = null;
$fontRegular = null;

// Jaribu fonts zilizopo
foreach (['arialbd.ttf', 'Arial Bold.ttf', 'DejaVuSans-Bold.ttf', 'OpenSans-Bold.ttf'] as $f) {
    if (file_exists($fontsDir . '/' . $f)) { $fontBold = $fontsDir . '/' . $f; break; }
}
foreach (['arial.ttf', 'Arial.ttf', 'DejaVuSans.ttf', 'OpenSans-Regular.ttf'] as $f) {
    if (file_exists($fontsDir . '/' . $f)) { $fontRegular = $fontsDir . '/' . $f; break; }
}

// Windows fonts fallback
if (!$fontBold && file_exists('C:\Windows\Fonts\arialbd.ttf')) $fontBold = 'C:\Windows\Fonts\arialbd.ttf';
if (!$fontRegular && file_exists('C:\Windows\Fonts\arial.ttf')) $fontRegular = 'C:\Windows\Fonts\arial.ttf';
if (!$fontBold) $fontBold = $fontRegular;
if (!$fontRegular) $fontRegular = $fontBold;

echo "Font bold: " . ($fontBold ?: 'NONE') . "\n";
echo "Font regular: " . ($fontRegular ?: 'NONE') . "\n\n";

if ($fontBold) {
    // Header text (white on navy band)
    $text = "CERTIFICATE OF AWARD";
    $size = 36;
    $bbox = imagettfbbox($size, 0, $fontBold, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, $size, 0, ($w - $tw) / 2, 145, $goldLight, $fontBold, $text);

    // "This is proudly presented to"
    $text = "This certificate is proudly presented to";
    $size = 20;
    $bbox = imagettfbbox($size, 0, $fontRegular, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, $size, 0, ($w - $tw) / 2, 300, $gray, $fontRegular, $text);

    // COMPANY NAME (hapa ndio download itaingiza jina — weka placeholder)
    $placeholder = "[COMPANY NAME]";
    $size = 52;
    $bbox = imagettfbbox($size, 0, $fontBold, $placeholder);
    $tw = $bbox[2] - $bbox[0];
    $companyY = 420;
    imagettftext($img, $size, 0, ($w - $tw) / 2, $companyY, $navy, $fontBold, $placeholder);

    // Divider line chini ya company name
    imagesetthickness($img, 2);
    imageline($img, 400, 450, $w - 400, 450, $gold);

    // "for outstanding achievement in"
    $text = "for outstanding achievement in";
    $size = 20;
    $bbox = imagettfbbox($size, 0, $fontRegular, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, $size, 0, ($w - $tw) / 2, 530, $gray, $fontRegular, $text);

    // AWARD NAME (hapa ndio download itaingiza jina la award)
    $placeholder = "[AWARD NAME]";
    $size = 32;
    $bbox = imagettfbbox($size, 0, $fontBold, $placeholder);
    $tw = $bbox[2] - $bbox[0];
    $awardY = 610;
    imagettftext($img, $size, 0, ($w - $tw) / 2, $awardY, $gold, $fontBold, $placeholder);

    // POSITION (hapa ndio download itaingiza position)
    $placeholder = "[POSITION]";
    $size = 28;
    $bbox = imagettfbbox($size, 0, $fontBold, $placeholder);
    $tw = $bbox[2] - $bbox[0];
    $posY = 700;
    imagettftext($img, $size, 0, ($w - $tw) / 2, $posY, $navy, $fontBold, $placeholder);

    // Bottom - signatures
    $sigY = $h - 200;
    $sigWidth = 200;

    // Left signature
    $sig1X = 350;
    imagesetthickness($img, 1);
    imageline($img, $sig1X - $sigWidth/2, $sigY, $sig1X + $sigWidth/2, $sigY, $navy);
    $text = "Director General";
    $size = 16;
    $bbox = imagettfbbox($size, 0, $fontBold, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, $size, 0, $sig1X - $tw/2, $sigY + 30, $navy, $fontBold, $text);
    $text = "TANTRADE";
    $bbox = imagettfbbox(14, 0, $fontRegular, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, 14, 0, $sig1X - $tw/2, $sigY + 55, $gray, $fontRegular, $text);

    // Right signature
    $sig2X = $w - 350;
    imageline($img, $sig2X - $sigWidth/2, $sigY, $sig2X + $sigWidth/2, $sigY, $navy);
    $text = "Exhibition Coordinator";
    $bbox = imagettfbbox($size, 0, $fontBold, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, $size, 0, $sig2X - $tw/2, $sigY + 30, $navy, $fontBold, $text);
    $text = "TANTRADE";
    $bbox = imagettfbbox(14, 0, $fontRegular, $text);
    $tw = $bbox[2] - $bbox[0];
    imagettftext($img, 14, 0, $sig2X - $tw/2, $sigY + 55, $gray, $fontRegular, $text);

} else {
    // Fallback: built-in fonts
    imagestring($img, 5, 550, 130, "CERTIFICATE OF AWARD", $goldLight);
    imagestring($img, 3, 600, 300, "This certificate is proudly presented to", $gray);
    imagestring($img, 5, 650, 400, "[COMPANY NAME]", $navy);
    imagestring($img, 3, 650, 530, "for outstanding achievement in", $gray);
    imagestring($img, 4, 650, 600, "[AWARD NAME]", $gold);
    imagestring($img, 4, 700, 690, "[POSITION]", $navy);
    imagestring($img, 3, 350, 900, "Director General", $navy);
    imagestring($img, 3, 1100, 900, "Exhibition Coordinator", $navy);
}

// Save
$outDir = public_path('awards/templates');
@mkdir($outDir, 0755, true);
$filename = 'certificate_template_' . date('Ymd_His') . '.png';
$path = $outDir . '/' . $filename;

imagepng($img, $path, 9);
imagedestroy($img);

echo "✅ Template imeundwa: awards/templates/$filename\n";
echo "   Size: " . number_format(filesize($path)) . " bytes\n";
echo "   URL: /awards/templates/$filename\n";
echo "\nTemplate hii ina placeholders:\n";
echo "  [COMPANY NAME]   → itajazwa na jina la kampuni\n";
echo "  [AWARD NAME]     → itajazwa na jina la award\n";
echo "  [POSITION]       → itajazwa na position (1st, 2nd, 3rd)\n";