<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$updated = DB::table('awards')->update(['certificate_path' => 'awards/templates/certificate_template_20261112_110419.png']);
echo "✅ Awards updated: $updated records\n";