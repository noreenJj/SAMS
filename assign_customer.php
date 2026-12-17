<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$customer = DB::table('users')->where('email', 'test.customer@tradefair.local')->first();
$company = DB::table('companies')->where('status', 1)->first();

if (!$customer || !$company) { echo "❌ Customer au company haipo\n"; exit(1); }

$exists = DB::table('company_admins')->where('adminId', $customer->user_uuid)->exists();
if ($exists) {
    echo "⚠ Mapping ipo tayari\n";
} else {
    DB::table('company_admins')->insert([
        'referenceId' => (string) Str::uuid(),
        'companyId'   => $company->companyID,
        'adminId'     => $customer->user_uuid,
    ]);
    echo "✅ Customer amepewa company: {$company->companyName}\n";
}