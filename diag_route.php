<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Route;

echo "=== ROUTE: award.download ===\n";
$r = Route::getRoutes()->getByName('award.download');
if ($r) {
    echo "  URI:      " . $r->uri() . "\n";
    echo "  Methods:  " . implode(',', $r->methods()) . "\n";
    echo "  Action:   " . $r->getActionName() . "\n";
    echo "  Params:   " . implode(',', $r->parameterNames()) . "\n";
} else {
    echo "  ❌ Route 'award.download' haipo\n";
}

echo "\n=== ALL ROUTES CONTAINING 'award' + 'download' ===\n";
foreach (Route::getRoutes() as $route) {
    if (stripos($route->uri(), 'award') !== false && stripos($route->uri(), 'download') !== false) {
        echo "  {$route->methods()[0]}  {$route->uri()}\n";
        echo "    → name: " . ($route->getName() ?? '(none)') . "\n";
        echo "    → action: " . $route->getActionName() . "\n\n";
    }
}

echo "=== SEARCH IN routes/web.php ===\n";
$routes = file_get_contents('routes/web.php');
$lines = explode("\n", $routes);
foreach ($lines as $i => $line) {
    if (stripos($line, 'award') !== false && stripos($line, 'download') !== false) {
        echo "  Line " . ($i+1) . ": " . trim($line) . "\n";
        // Print next 3 lines for context
        for ($j = 1; $j <= 3; $j++) {
            if (isset($lines[$i+$j])) echo "           " . trim($lines[$i+$j]) . "\n";
        }
        echo "\n";
    }
}