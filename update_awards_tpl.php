<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$tplPath = 'awards/templates/certificate_template_20261112_104221.png';
$testCompanyId = '001ae818-0344-4f58-b0ad-de02b50aec6e';

$updated = DB::table('awards')->where('companyID', $testCompanyId)->update(['certificate_path' => $tplPath]);
echo "Awards updated with template: $updated\n";