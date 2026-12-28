<?php

namespace Database\Seeders;

use App\Support\SamsPermissionCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SamsPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $nextId = (int) DB::table('permissions')->max('id');

        foreach (SamsPermissionCatalog::all() as $name) {
            $existing = DB::table('permissions')
                ->where('guard_name', 'web')
                ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                ->first();

            if ($existing) {
                if ($existing->name !== $name) {
                    DB::table('permissions')->where('id', $existing->id)->update([
                        'name' => $name,
                        'updated_at' => now(),
                    ]);
                }
                continue;
            }

            $nextId++;
            DB::table('permissions')->insert([
                'id' => $nextId,
                'name' => $name,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->migrateOldAssignments();
        $this->assignCatalogToSuperAdmin();
        $this->removeObsoletePermissions();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function migrateOldAssignments(): void
    {
        $aliases = SamsPermissionCatalog::aliases();
        $menuMap = SamsPermissionCatalog::menuGateMap();
        $catalog = array_flip(SamsPermissionCatalog::all());
        $permissions = DB::table('permissions')->get();
        $idByName = $permissions->pluck('id', 'name');

        foreach ($permissions as $permission) {
            if (isset($catalog[$permission->name])) {
                continue;
            }

            $targets = [];
            if (isset($aliases[$permission->name])) {
                $targets[] = $aliases[$permission->name];
            }
            if (isset($menuMap[$permission->name])) {
                $targets = array_merge($targets, $menuMap[$permission->name]);
            }

            foreach (array_unique($targets) as $target) {
                if (!isset($idByName[$target])) {
                    continue;
                }
                $this->copyAssignments((int) $permission->id, (int) $idByName[$target]);
            }
        }
    }

    private function copyAssignments(int $fromPermissionId, int $toPermissionId): void
    {
        $roleIds = DB::table('role_has_permissions')
            ->where('permission_id', $fromPermissionId)
            ->pluck('role_id');

        foreach ($roleIds as $roleId) {
            $exists = DB::table('role_has_permissions')
                ->where('permission_id', $toPermissionId)
                ->where('role_id', $roleId)
                ->exists();
            if (!$exists) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $toPermissionId,
                    'role_id' => $roleId,
                ]);
            }
        }

        $models = DB::table('model_has_permissions')
            ->where('permission_id', $fromPermissionId)
            ->get();

        foreach ($models as $model) {
            $exists = DB::table('model_has_permissions')
                ->where('permission_id', $toPermissionId)
                ->where('model_type', $model->model_type)
                ->where('model_id', $model->model_id)
                ->exists();
            if (!$exists) {
                DB::table('model_has_permissions')->insert([
                    'permission_id' => $toPermissionId,
                    'model_type' => $model->model_type,
                    'model_id' => $model->model_id,
                ]);
            }
        }
    }

    private function assignCatalogToSuperAdmin(): void
    {
        $role = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();
        if (!$role) {
            return;
        }

        $permissionIds = Permission::where('guard_name', 'web')
            ->whereIn('name', SamsPermissionCatalog::all())
            ->pluck('id');

        foreach ($permissionIds as $permissionId) {
            $exists = DB::table('role_has_permissions')
                ->where('permission_id', $permissionId)
                ->where('role_id', $role->id)
                ->exists();
            if (!$exists) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permissionId,
                    'role_id' => $role->id,
                ]);
            }
        }
    }

    private function removeObsoletePermissions(): void
    {
        $keep = SamsPermissionCatalog::all();
        $obsoleteIds = DB::table('permissions')
            ->get(['id', 'name'])
            ->reject(fn ($permission) => in_array($permission->name, $keep, true))
            ->pluck('id');

        if ($obsoleteIds->isEmpty()) {
            return;
        }

        DB::table('role_has_permissions')->whereIn('permission_id', $obsoleteIds)->delete();
        DB::table('model_has_permissions')->whereIn('permission_id', $obsoleteIds)->delete();
        DB::table('permissions')->whereIn('id', $obsoleteIds)->delete();
    }
}
