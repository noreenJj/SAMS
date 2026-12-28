<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ExhibitorMenuPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view-booking-menu',
            'view-space-booking-submenu',
            'view-service-booking-submenu',
            'book-services',
            'view-company-menu',
            'view-company-submenu',
            'view-contracts',
            'view-contracts-submenu',
            'view-exhibition-badges-car-stickers-menu',
            'view-manage-exhibition-badges-submenu',
            'view-badges-list',
            'view-manage-car-stickers-submenu',
            'view-stickers',
            'view-virtual-exhibition-management-menu',
            'view-virtual-pavilions',
            'view-virtual-pavilions-submenu',
            'view-virtual-services',
            'view-analytics-submenu',
            'view-dashboard-submenu',
            'view-dashboard-exhibitor-invoice-status-graph',
            'view-dashboard-exhibitor-payments-tzs-graph',
            'view-dashboard-exhibitor-payments-usd-graph',
            'view-startapp-tradefair-module',
            'view-startapp-epermit-module',
            'view-find-partners-submenu',
            'view-my-b2b-profile-submenu',
            'view-my-meetings-submenu',
            'view-my-subscription-submenu',
            'view-notifications-submenu',
            'view-subscription-plans-submenu',
            'access-exhibitor-b2b',
        ];

        foreach (['Exhibitor', 'Customer'] as $roleName) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if (!$role) {
                continue;
            }

            foreach ($permissions as $permissionName) {
                $permission = Permission::where('name', $permissionName)->where('guard_name', 'web')->first();
                if (!$permission) {
                    continue;
                }

                $exists = DB::table('role_has_permissions')
                    ->where('permission_id', $permission->id)
                    ->where('role_id', $role->id)
                    ->exists();

                if (!$exists) {
                    DB::table('role_has_permissions')->insert([
                        'permission_id' => $permission->id,
                        'role_id' => $role->id,
                    ]);
                }
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
