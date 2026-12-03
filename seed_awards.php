<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$user = DB::table('users')->where('email', 'test.exhibitor@tradefair.local')->first();
if (!$user) { echo "❌ Test exhibitor haipo\n"; exit(1); }

$companyId = $user->myCompany ?? $user->user_uuid;
$userId = $user->user_uuid;

echo "Company: $companyId\n\n";

// Futa awards za test kwanza
$deleted = DB::table('awards')->where('companyID', $companyId)->delete();
echo "Awards zilizofutwa: $deleted\n\n";

$awards = [
    [
        'award_name'        => 'Best Innovation Award',
        'award_position'    => '1st Place',
        'award_description' => 'Outstanding innovation in agricultural technology demonstrated at the 2025 Dar es Salaam International Trade Fair.',
        'exhibition_year'   => '2025',
    ],
    [
        'award_name'        => 'Excellence in Customer Service',
        'award_position'    => '2nd Place',
        'award_description' => 'Recognized for exceptional customer engagement and service quality during the trade fair exhibition.',
        'exhibition_year'   => '2025',
    ],
    [
        'award_name'        => 'Best Booth Design',
        'award_position'    => '1st Place',
        'award_description' => 'Creative and professional booth design that attracted significant visitor engagement.',
        'exhibition_year'   => '2024',
    ],
    [
        'award_name'        => 'Most Sustainable Exhibitor',
        'award_position'    => '3rd Place',
        'award_description' => 'Commitment to sustainable practices and environmental responsibility throughout the exhibition.',
        'exhibition_year'   => '2024',
    ],
];

foreach ($awards as $award) {
    DB::table('awards')->insert([
        'award_id'           => Str::uuid()->toString(),
        'companyID'          => $companyId,
        'userID'             => $userId,
        'exhibition_year'    => $award['exhibition_year'],
        'award_name'         => $award['award_name'],
        'award_position'     => $award['award_position'],
        'award_description'  => $award['award_description'],
        'certificate_path'   => null,
        'award_photo_path'   => null,
        'created_by'         => $userId,
        'created_at'         => now(),
        'updated_at'         => now(),
    ]);
    echo "  ✅ {$award['award_name']} ({$award['award_position']}, {$award['exhibition_year']})\n";
}

echo "\n✅ Awards 4 zimeongezwa\n";
$count = DB::table('awards')->where('companyID', $companyId)->count();
echo "Total kwa company: $count\n";