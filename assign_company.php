<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// 1. Chukua test exhibitor
$exhibitor = DB::table('users')->where('email', 'test.exhibitor@tradefair.local')->first();
if (!$exhibitor) { echo "❌ Test exhibitor haipo\n"; exit(1); }
echo "Exhibitor UUID: {$exhibitor->user_uuid}\n";

// 2. Chagua company iliyopo (ya kwanza)
$company = DB::table('companies')->where('status', 1)->first();
if (!$company) { echo "❌ Hakuna company hai\n"; exit(1); }
echo "Company: {$company->companyName} ({$company->companyID})\n";

// 3. Ongeza mapping kama haipo
$exists = DB::table('company_admins')->where('adminId', $exhibitor->user_uuid)->exists();
if ($exists) {
    echo "⚠ Mapping ipo tayari\n";
} else {
    DB::table('company_admins')->insert([
        'referenceId' => (string) Str::uuid(),
        'companyId'   => $company->companyID,
        'adminId'     => $exhibitor->user_uuid,
    ]);
    echo "✅ Mapping imeongezwa\n";
}

// 4. Thibitisha
$check = DB::table('company_admins')->where('adminId', $exhibitor->user_uuid)->first();
echo "\ncompany_admins: " . json_encode($check) . "\n";