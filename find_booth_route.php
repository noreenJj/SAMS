<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

echo "=== ROUTE: /spaceManagement/booths ===\n";
foreach (Route::getRoutes() as $r) {
    if ($r->uri() === 'spaceManagement/booths') {
        echo "  Name: {$r->getName()}\n";
        echo "  Action: {$r->getActionName()}\n";
        echo "  Middleware: " . implode(', ', $r->middleware()) . "\n\n";
    }
}