<?php
$file = 'app/Http/Controllers/SAC/CertificateController.php';
$content = file_get_contents($file);
copy($file, $file . '.bak_delegate_' . date('YmdHis'));

// Tafuta downloadAward() method yote
$pattern = '/(public function downloadAward\s*\([^)]*\)\s*\{)([\s\S]*?)(\n    \}\s*\n\s*\/\*\*)/';

if (!preg_match($pattern, $content, $m)) {
    echo "❌ downloadAward() haikupatikana kwa regex\n";
    exit(1);
}

echo "✅ downloadAward() imepatikana (" . strlen($m[2]) . " bytes body)\n";

// Badilisha body iitishe AwardController@download
$newBody = <<<'BODY'

        // Delegate to AwardController@download (with PDF generation + company name)
        $awardController = new \App\Http\Controllers\SAC\AwardController();
        return $awardController->download($awardId);
BODY;

$newContent = preg_replace($pattern, $m[1] . $newBody . $m[3], $content, 1);

if ($newContent === $content) {
    echo "❌ preg_replace imeshindwa\n";
    exit(1);
}

file_put_contents($file, $newContent);
echo "✅ downloadAward() sasa inadelegate kwa AwardController@download\n";

// Syntax check
exec('php -l ' . escapeshellarg($file), $out, $code);
echo implode("\n", $out) . "\n";
echo $code === 0 ? "✅ Syntax SAHIHI\n" : "❌ Syntax ERROR\n";