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

// Permissions mpya zilizogundulika kwenye controllers
$permissions = [
    'Company Registration',      // myCompanyList, CompanyProfile
    'View All Menu',             // LevelOne/TwoMenus
    'Manage Invoices',           // adviceNoteController
    'Manage Advatisment',        // TextAdvertisementController
    'Manage Advatisments',
    'View Advertisements',       // AdvertisementsController
    'Approve Invoice',           // controlNoRequestController
    'Reject Invoice',
    'View Confirmed Invoice',
    'View ConfirmedInvoice',
    'View Booking Space Categories',
    'View Booking Page',
    'View Booth',
    'View Booths',
    'View Space',
    'View Spaces',
    'View Any Space',
];

$granted = 0;
$notFound = [];

foreach ($permissions as $permName) {
    $perm = Permission::where('name', $permName)->first();
    if ($perm) {
        if (!$exhibitor->hasPermissionTo($permName)) {
            $exhibitor->givePermissionTo($perm);
            $granted++;
            echo "  ✅ Granted: {$permName}\n";
        }
    } else {
        $notFound[] = $permName;
    }
}

echo "\n✅ Granted: {$granted} new permissions\n";
if (!empty($notFound)) {
    echo "⚠ Hazipo kwenye DB (skip):\n";
    foreach ($notFound as $p) echo "  - {$p}\n";
}

app()[PermissionRegistrar::class]->forgetCachedPermissions();
echo "\nExhibitor permissions sasa: " . $exhibitor->permissions()->count() . "\n";