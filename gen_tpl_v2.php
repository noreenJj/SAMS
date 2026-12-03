<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$w = 1600; $h = 1131;
$img = imagecreatetruecolor($w, $h);
imageantialias($img, true);

// Colors — elegant navy + gold palette
$white     = imagecolorallocate($img, 255, 255, 255);
$navy      = imagecolorallocate($img, 26, 54, 93);
$navyDark  = imagecolorallocate($img, 15, 35, 65);
$gold      = imagecolorallocate($img, 201, 162, 39);
$goldLight = imagecolorallocate($img, 255, 215, 0);
$goldDark  = imagecolorallocate($img, 165, 125, 20);
$gray      = imagecolorallocate($img, 100, 116, 139);
$grayLight = imagecolorallocate($img, 160, 170, 185);

imagefill($img, 0, 0, $white);

// === BORDERS ===
imagesetthickness($img, 14);
imagerectangle($img, 40, 40, $w - 40, $h - 40, $gold);

imagesetthickness($img, 3);
imagerectangle($img, 72, 72, $w - 72, $h - 72, $navy);

// === TOP BAND ===
imagefilledrectangle($img, 74, 74, $w - 74, 190, $navy);
imagefilledrectangle($img, 74, 190, $w - 74, 196, $goldLight);

// === CORNER DECORATIONS (small gold triangles) ===
function drawCornerTri($img, $x, $y, $size, $dir, $color) {
    if ($dir === 'tl')      $pts = [$x, $y, $x + $size, $y, $x, $y + $size];
    elseif ($dir === 'tr') $pts = [$x, $y, $x - $size, $y, $x, $y + $size];
    elseif ($dir === 'bl') $pts = [$x, $y, $x + $size, $y, $x, $y - $size];
    else                    $pts = [$x, $y, $x - $size, $y, $x, $y - $size];
    imagefilledpolygon($img, $pts, 3, $color);
}
drawCornerTri($img, 76, 76, 45, 'tl', $gold);
drawCornerTri($img, $w - 76, 76, 45, 'tr', $gold);
drawCornerTri($img, 76, $h - 76, 45, 'bl', $gold);
drawCornerTri($img, $w - 76, $h - 76, 45, 'br', $gold);

// === FONTS ===
$fontsDir = public_path('fonts');
@mkdir($fontsDir, 0755, true);
$fontBold = null; $fontRegular = null;
foreach (['arialbd.ttf', 'DejaVuSans-Bold.ttf'] as $f) {
    if (file_exists($fontsDir . '/' . $f)) { $fontBold = $fontsDir . '/' . $f; break; }
}
foreach (['arial.ttf', 'DejaVuSans.ttf'] as $f) {
    if (file_exists($fontsDir . '/' . $f)) { $fontRegular = $fontsDir . '/' . $f; break; }
}
if (!$fontBold && file_exists('C:\Windows\Fonts\arialbd.ttf')) $fontBold = 'C:\Windows\Fonts\arialbd.ttf';
if (!$fontRegular && file_exists('C:\Windows\Fonts\arial.ttf')) $fontRegular = 'C:\Windows\Fonts\arial.ttf';
if (!$fontBold) $fontBold = $fontRegular;
if (!$fontRegular) $fontRegular = $fontBold;
if (!$fontBold) die("❌ Hakuna fonts\n");

// === HELPER: centered text at target Y with auto-shrink ===
function drawCtr($img, $size, $font, $text, $color, $targetY, $maxWRatio = 0.85) {
    $w = imagesx($img);
    $maxW = $w * $maxWRatio;
    $bbox = imagettfbbox($size, 0, $font, $text);
    $tw = $bbox[2] - $bbox[0];
    while ($tw > $maxW && $size > 15) {
        $size -= 2;
        $bbox = imagettfbbox($size, 0, $font, $text);
        $tw = $bbox[2] - $bbox[0];
    }
    $x = ($w - $tw) / 2;
    $y = $targetY - ($bbox[7] + $bbox[1]) / 2;
    imagettftext($img, $size, 0, $x, $y, $color, $font, $text);
}

// === STATIC TEXT ===
drawCtr($img, 46, $fontBold, "CERTIFICATE OF AWARD", $goldLight, 145, 0.70);
drawCtr($img, 22, $fontRegular, "This certificate is proudly presented to", $gray, 245, 0.70);

// === DIVIDER ===
imagesetthickness($img, 2);
imageline($img, 440, 462, $w - 440, 462, $goldDark);

// === MID TEXT ===
drawCtr($img, 22, $fontRegular, "for outstanding achievement in", $gray, 505, 0.70);

// === SIGNATURES (bottom) ===
$sigY = $h - 200;
$sigLineW = 240;

imagesetthickness($img, 2);
imageline($img, 380 - $sigLineW/2, $sigY, 380 + $sigLineW/2, $sigY, $navy);
$bbox = imagettfbbox(18, 0, $fontBold, "Director General");
imagettftext($img, 18, 0, 380 - ($bbox[2] - $bbox[0])/2, $sigY + 38, $navy, $fontBold, "Director General");
$bbox = imagettfbbox(15, 0, $fontRegular, "TANTRADE");
imagettftext($img, 15, 0, 380 - ($bbox[2] - $bbox[0])/2, $sigY + 65, $gray, $fontRegular, "TANTRADE");

$rx = $w - 380;
imageline($img, $rx - $sigLineW/2, $sigY, $rx + $sigLineW/2, $sigY, $navy);
$bbox = imagettfbbox(18, 0, $fontBold, "Exhibition Coordinator");
imagettftext($img, 18, 0, $rx - ($bbox[2] - $bbox[0])/2, $sigY + 38, $navy, $fontBold, "Exhibition Coordinator");
$bbox = imagettfbbox(15, 0, $fontRegular, "TANTRADE");
imagettftext($img, 15, 0, $rx - ($bbox[2] - $bbox[0])/2, $sigY + 65, $gray, $fontRegular, "TANTRADE");

// === FOOTER ===
drawCtr($img, 14, $fontRegular, "Awarded during the Dar es Salaam International Trade Fair", $grayLight, $h - 100, 0.80);

// === SAVE ===
$outDir = public_path('awards/templates');
@mkdir($outDir, 0755, true);
$filename = 'certificate_template_' . date('Ymd_His') . '.png';
$path = $outDir . '/' . $filename;
imagepng($img, $path, 9);
imagedestroy($img);

echo "✅ Template imeundwa: awards/templates/$filename\n";
echo "   Size: " . number_format(filesize($path)) . " bytes\n";
echo "   Font bold:    $fontBold\n";
echo "   Font regular: $fontRegular\n";
echo "\nText positions (visual % from top):\n";
echo "  Company:  35.4%  (overlay will fill here)\n";
echo "  Award:    54.8%  (overlay will fill here)\n";
echo "  Position: 63.7%  (overlay will fill here)\n";