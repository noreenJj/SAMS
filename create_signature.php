<?php

$width = 400;
$height = 150;
$image = imagecreatetruecolor($width, $height);
$white = imagecolorallocate($image, 255, 255, 255);
imagefill($image, 0, 0, $white);
$black = imagecolorallocate($image, 0, 0, 0);

$points = [
    [30, 80], [50, 40], [70, 80], [90, 40], [110, 80],
    [130, 50], [150, 80], [170, 40], [190, 80], [210, 50],
    [230, 80], [250, 40], [270, 80], [290, 60], [310, 80],
    [330, 50], [350, 80]
];

for ($i = 0; $i < count($points) - 1; $i++) {
    imageline($image, $points[$i][0], $points[$i][1], $points[$i+1][0], $points[$i+1][1], $black);
}

imagestring($image, 5, 30, 110, 'John Doe', $black);
imagestring($image, 3, 30, 130, 'Director General', $black);

$filename = 'tantrade_signature.png';
$fullPath = __DIR__ . '/storage/app/public/signatures/' . $filename;
imagepng($image, $fullPath);
imagedestroy($image);

echo "✅ PNG signature imeundwa: $fullPath\n";
echo "   Size: " . filesize($fullPath) . " bytes\n";