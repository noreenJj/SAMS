<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\Route;

echo "=== Route ya exhibition_space_booking ===\n";
foreach (Route::getRoutes() as $r) {
    if ($r->uri() === 'exhibition_space_booking') {
        echo "  Name: {$r->getName()}\n";
        echo "  Action: {$r->getActionName()}\n";
        echo "  Middleware: " . implode(', ', $r->middleware()) . "\n\n";
    }
}

echo "=== Angalia layouts.app structure ===\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $lines = file($layoutPath);
    echo "Total lines: " . count($lines) . "\n";
    echo "\n--- Mistari 1-60 ---\n";
    foreach (array_slice($lines, 0, 60) as $n => $line) {
        echo "  " . ($n+1) . ": " . $line;
    }
}

echo "\n=== Angalia sidebar include kwenye layouts ===\n";
if (file_exists($layoutPath)) {
    $content = file_get_contents($layoutPath);
    if (strpos($content, '@include(\'layouts.sidebar\')') !== false) {
        echo "  ✅ @include('layouts.sidebar') Ipo\n";
    } else {
        echo "  ❌ @include('layouts.sidebar') HAIKU\n";
    }
}