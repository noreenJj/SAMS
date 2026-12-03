<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== PAVILIONS COLUMNS ===\n";
foreach (Schema::getColumnListing('pavilions') as $c) echo "  $c\n";

echo "\n=== BOOTHS COLUMNS ===\n";
foreach (Schema::getColumnListing('booths') as $c) echo "  $c\n";

echo "\n=== SPACE_CATEGORIES COLUMNS ===\n";
foreach (Schema::getColumnListing('space_categories') as $c) echo "  $c\n";