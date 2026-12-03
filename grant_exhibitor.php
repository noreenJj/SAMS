<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

app()[PermissionRegistrar::class]->forgetCachedPermissions();

$exhibitor = Role::where('name', 'Exhibitor')->first();
if (!$exhibitor) { echo "❌ Exhibitor role haipo\n"; exit(1); }

// Permissions muhimu kwa exhibitor
$permissions = [
    'Book Space',
    'View My Profile',
    'Manage Profile',
    'View Company',
    'View My Invoice',
    'View My Bookings',
    'View Exhibitor Badges',
    'Create Member Badges',
    'View Product',
    'Create Product',
    'Update Product',
    'View Sub-Exhibitors',
    'View My Invoice Menu',
    'View Collections Reports',
    'View My Invoice',
    'Request ControlNumber',
    'Download Invoice',
    'Confirm Participation',
    'View ePermitDashboard',
];

$granted = 0;
$notFound = [];

foreach ($permissions as $permName) {
    $perm = Permission::where('name', $permName)->first();
    if ($perm) {
        if (!$exhibitor->hasPermissionTo($permName)) {
            $exhibitor->givePermissionTo($perm);
            $granted++;
        }
    } else {
        $notFound[] = $permName;
    }
}

echo "✅ Granted: {$granted} permissions\n";
if (!empty($notFound)) {
    echo "⚠ Hazipo kwenye DB (skip):\n";
    foreach ($notFound as $p) echo "  - {$p}\n";
}

// Refresh
app()[PermissionRegistrar::class]->forgetCachedPermissions();
echo "\nExhibitor permissions sasa: " . $exhibitor->permissions()->count() . "\n";