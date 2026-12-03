<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Sidebar blade candidates ===\n";
$dirs = [
    resource_path('views/layouts'),
    resource_path('views/partials'),
    resource_path('views/includes'),
    resource_path('views/components'),
    resource_path('views'),
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.blade.php');
    foreach ($files as $f) {
        $content = file_get_contents($f);
        if (strpos($content, 'level_two_menuses') !== false || 
            strpos($content, 'level_two_menu_link') !== false ||
            strpos($content, 'menuses') !== false) {
            echo "  {$f}\n";
        }
    }
}