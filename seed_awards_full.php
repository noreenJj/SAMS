<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

echo "=== SAC AWARDS FULL SEEDER ===\n\n";

// 1. Clear existing [SEED] awards
$deleted = DB::table('awards')->where('award_description', 'like', '[SEED]%')->delete();
echo "Test awards zilizofutwa: $deleted\n\n";

// 2. Test exhibitor
$testUser = DB::table('users')->where('email', 'test.exhibitor@tradefair.local')->first();
if (!$testUser) { echo "❌ Test exhibitor haipo\n"; exit(1); }
$testCompanyId = $testUser->myCompany ?? $testUser->user_uuid;
$testUserId = $testUser->user_uuid;
echo "Test company: $testCompanyId\n";

// 3. Other companies for variety
$otherCompanies = DB::table('companies')
    ->where('companyID', '!=', $testCompanyId)
    ->where('status', 1)
    ->limit(3)
    ->get();
echo "Other companies: " . $otherCompanies->count() . "\n\n";

// 4. Public dirs
$publicDir = public_path('awards');
File::ensureDirectoryExists($publicDir);

// 5. Helper: create dummy PNG photo
function createDummyPhoto($dir, $awardName, $position) {
    $filename = 'photo_' . Str::slug($awardName) . '_' . Str::random(6) . '.png';
    $path = $dir . '/' . $filename;
    
    if (function_exists('imagecreatetruecolor')) {
        $img = imagecreatetruecolor(600, 400);
        $bg = imagecolorallocate($img, 30, 60, 114);
        $gold = imagecolorallocate($img, 255, 215, 0);
        $white = imagecolorallocate($img, 255, 255, 255);
        $gray = imagecolorallocate($img, 200, 200, 200);
        imagefill($img, 0, 0, $bg);
        // Trophy
        imagefilledellipse($img, 300, 130, 100, 100, $gold);
        imagefilledrectangle($img, 280, 180, 320, 260, $gold);
        imagefilledrectangle($img, 240, 260, 360, 290, $gold);
        // Text
        imagestring($img, 5, 200, 320, "AWARD PHOTO", $gray);
        imagestring($img, 4, 230, 350, $position, $white);
        imagepng($img, $path);
        imagedestroy($img);
    } else {
        $logo = public_path('images/logo.jpg');
        if (file_exists($logo)) copy($logo, $path);
    }
    return 'awards/' . $filename;
}

// 6. Helper: create dummy PDF
function createDummyPDF($dir, $awardName, $companyName, $position, $year) {
    $filename = 'cert_' . Str::slug($awardName) . '_' . Str::random(6) . '.pdf';
    $path = $dir . '/' . $filename;
    
    // Try DomPDF
    $domPdfClass = 'Barryvdh\DomPDF\Facade\Pdf';
    if (!class_exists($domPdfClass)) $domPdfClass = 'Barryvdh\DomPDF\Facade';
    if (class_exists($domPdfClass)) {
        try {
            $html = '<html><head><style>body{font-family:sans-serif;text-align:center;padding:100px;} h1{font-size:48px;color:#1e3c72;margin-bottom:40px;} p{font-size:20px;color:#333;margin:15px 0;} .gold{color:#ffd700;font-weight:bold;font-size:28px;}</style></head><body>';
            $html .= '<h1>AWARD CERTIFICATE</h1>';
            $html .= '<p>This certificate is awarded to</p>';
            $html .= '<p class="gold">' . htmlspecialchars($companyName) . '</p>';
            $html .= '<p>for</p>';
            $html .= '<p class="gold">' . htmlspecialchars($awardName) . '</p>';
            $html .= '<p>Position: ' . htmlspecialchars($position) . ' — Year: ' . htmlspecialchars($year) . '</p>';
            $html .= '<p style="margin-top:60px;font-size:14px;color:#888;">Dar es Salaam International Trade Fair</p>';
            $html .= '</body></html>';
            $pdf = $domPdfClass::loadHTML($html);
            $pdf->save($path);
            if (file_exists($path) && filesize($path) > 100) {
                return 'awards/' . $filename;
            }
        } catch (\Exception $e) {}
    }
    
    // Fallback: minimal PDF (text-based)
    $content = "%PDF-1.4\n";
    $content .= "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n";
    $content .= "2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n";
    $content .= "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>endobj\n";
    $content .= "4 0 obj<</Length 120>>stream\nBT /F1 20 Tf 100 700 Td (AWARD CERTIFICATE) Tj 0 -40 Td /F1 14 Tf (" . addslashes($awardName) . ") Tj 0 -30 Td (" . addslashes($position) . " - " . addslashes($year) . ") Tj ET\nendstream\nendobj\n";
    $content .= "5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\n";
    $content .= "trailer<</Root 1 0 R/Size 6>>\n%%EOF";
    file_put_contents($path, $content);
    return 'awards/' . $filename;
}

// 7. Seed test exhibitor awards (5 awards)
echo "--- AWARDS ZA TEST EXHIBITOR ---\n";
$testAwards = [
    ['Best Innovation Award', '1st Place', '2025', 'Outstanding innovation in agricultural technology at the 2025 Dar es Salaam International Trade Fair.'],
    ['Excellence in Customer Service', '2nd Place', '2025', 'Recognized for exceptional customer engagement and service quality during the fair.'],
    ['Best Booth Design', '1st Place', '2024', 'Creative and professional booth design that attracted significant visitor engagement.'],
    ['Most Sustainable Exhibitor', '3rd Place', '2024', 'Commitment to sustainable practices and environmental responsibility.'],
    ['Innovation in Digital Solutions', '1st Place', '2026', 'Leading digital transformation with innovative exhibition technology.'],
];

foreach ($testAwards as $award) {
    $photoPath = createDummyPhoto($publicDir, $award[0], $award[1]);
    $certPath = createDummyPDF($publicDir, $award[0], 'Test Company', $award[1], $award[2]);
    
    DB::table('awards')->insert([
        'award_id' => Str::uuid()->toString(),
        'companyID' => $testCompanyId,
        'userID' => $testUserId,
        'exhibition_year' => $award[2],
        'award_name' => $award[0],
        'award_position' => $award[1],
        'award_description' => '[SEED] ' . $award[3],
        'certificate_path' => $certPath,
        'award_photo_path' => $photoPath,
        'created_by' => $testUserId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "  ✅ {$award[0]} ({$award[1]}, {$award[2]})\n";
}

// 8. Seed other companies' awards
if ($otherCompanies->count() > 0) {
    echo "\n--- AWARDS ZA COMPANIES ZINGINE (SAC admin ataziona) ---\n";
    $otherAwardsTemplates = [
        ['Best Export Company', '1st Place', '2025', 'Top exporter of the year in agricultural products.'],
        ['Innovation Award', '2nd Place', '2025', 'Innovation in manufacturing and production.'],
        ['Green Award', '1st Place', '2024', 'Sustainability champion in eco-friendly practices.'],
        ['Best New Exhibitor', '1st Place', '2026', 'Outstanding first-time exhibitor performance.'],
        ['Customer Choice Award', '2nd Place', '2024', 'Voted by visitors for product quality.'],
    ];
    
    $idx = 0;
    foreach ($otherCompanies as $company) {
        $numAwards = ($idx % 2 == 0) ? 2 : 1;
        for ($i = 0; $i < $numAwards && isset($otherAwardsTemplates[$idx]); $i++) {
            $award = $otherAwardsTemplates[$idx];
            $idx++;
            
            $photoPath = createDummyPhoto($publicDir, $award[0], $award[1]);
            $certPath = createDummyPDF($publicDir, $award[0], $company->companyName ?? 'Company', $award[1], $award[2]);
            
            DB::table('awards')->insert([
                'award_id' => Str::uuid()->toString(),
                'companyID' => $company->companyID,
                'userID' => $company->companyID,
                'exhibition_year' => $award[2],
                'award_name' => $award[0],
                'award_position' => $award[1],
                'award_description' => '[SEED] ' . $award[3],
                'certificate_path' => $certPath,
                'award_photo_path' => $photoPath,
                'created_by' => $testUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "  ✅ {$award[0]} for " . ($company->companyName ?? 'Company') . " ({$award[1]}, {$award[2]})\n";
        }
    }
}

// 9. Summary
$total = DB::table('awards')->where('award_description', 'like', '[SEED]%')->count();
$testCount = DB::table('awards')->where('companyID', $testCompanyId)->where('award_description', 'like', '[SEED]%')->count();
echo "\n=== SUMMARY ===\n";
echo "Total awards za seed: $total\n";
echo "  - Test exhibitor: $testCount\n";
echo "  - Companies zingine: " . ($total - $testCount) . "\n";
echo "\n✅ Seeder imekamilika!\n";
echo "\nTest URLs:\n";
echo "  SAC admin:    /sac/award\n";
echo "  Exhibitor:    /sac/my-awards\n";