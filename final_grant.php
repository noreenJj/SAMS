<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

app()[PermissionRegistrar::class]->forgetCachedPermissions();

$exhibitor = Role::where('name', 'Exhibitor')->first();

// Permissions muhimu zilizobaki
$permissions = [
    'Change My Password',   // myprofileController
    'View Booking Inquiries',
    'View Booking Progress Reports',
    'View Booking Events',
    'View Any Booked Service',
    'Create Book Service',
    'View My Profile',
];

$granted = 0;
foreach ($permissions as $permName) {
    $perm = Permission::where('name', $permName)->first();
    if ($perm && !$exhibitor->hasPermissionTo($permName)) {
        $exhibitor->givePermissionTo($perm);
        $granted++;
        echo "  ✅ {$permName}\n";
    }
}

app()[PermissionRegistrar::class]->forgetCachedPermissions();
echo "\n✅ Granted {$granted} more. Total: " . $exhibitor->permissions()->count() . "\n";