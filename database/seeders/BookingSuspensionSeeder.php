<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class BookingSuspensionSeeder extends Seeder
{
    /**
     * Creates the hold and release permissions, following the existing split: whoever can
     * transfer a booking can put one on hold, and whoever approves transfers can release.
     *
     * @return void
     */
    public function run()
    {
        foreach (['suspend-booking' => 'transfer-booking', 'release-booking' => 'approve-transfer'] as $name => $existing) {
            $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            $roles = Permission::where('name', $existing)->first()->roles ?? collect();

            foreach ($roles as $role) {
                $role->givePermissionTo($permission);
                echo "✓ {$name} given to role: {$role->name}\n";
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
