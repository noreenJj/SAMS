<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\Schema;

echo "\n=== PRODUCTS TABLE ===\n";
if (Schema::hasTable('products')) {
    echo "  ✅ Table ipo\n";
    foreach (Schema::getColumnListing('products') as $c) echo "    - $c\n";
} else {
    echo "  ❌ Table haipo\n";
    // Tafuta majina mengine
    echo "\n  Tables zinazofanana:\n";
    foreach (\DB::select('SHOW TABLES') as $t) {
        $name = array_values((array)$t)[0];
        if (stripos($name, 'product') !== false) echo "    - $name\n";
    }
}