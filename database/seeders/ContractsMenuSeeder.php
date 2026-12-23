<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ContractsMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create the permission if it doesn't exist
        Permission::firstOrCreate([
            'name' => 'view-contracts',
            'guard_name' => 'web'
        ]);

        echo "✓ Permission 'view-contracts' created/verified\n";

        // 2. Assign permission to roles 20, 21, and 34
        $roleIds = [20, 21, 34];
        foreach ($roleIds as $roleId) {
            $role = Role::find($roleId);
            if ($role) {
                if (!$role->hasPermissionTo('view-contracts')) {
                    $role->givePermissionTo('view-contracts');
                    echo "✓ Permission 'view-contracts' assigned to role: {$role->name} (ID: {$roleId})\n";
                } else {
                    echo "  Permission 'view-contracts' already assigned to role: {$role->name} (ID: {$roleId})\n";
                }
            } else {
                echo "⚠ Warning: Role with ID {$roleId} not found\n";
            }
        }

        // 3. Create menu item under Companies parent
        $companiesMenuId = '8c947bcc-a035-484f-8060-adc9c8d7a49a'; // Companies menu ID

        // Generate a unique UUID for the menu item
        $menuId = 'cc7e1ed5-f20f-42b6-bea9-eef26eacb001'; // Contracts menu UUID

        // The one contracts item in the sidebar opens Contracts Management.
        // An existing row is corrected, not skipped: some databases have it
        // pointing at the Contract Versions page (/sac/contract).
        $values = [
            'level_two_common_name' => 'Manage Contracts',
            'level_two_menu_status' => 1,
            'level_two_icon_name' => 'icon-file-text2',
            'level_two_menu_link' => 'contracts.index',
            'level_two_gate_name' => 'view-contracts',
            'upper_level_id' => $companiesMenuId,
            'level_two_menu_updated_at' => now(),
        ];

        $existing = DB::table('level_two_menuses')->where('level_two_menu_id', $menuId)->first()
            ?? DB::table('level_two_menuses')->where('level_two_common_name', 'Manage Contracts')->first();

        if ($existing) {
            $menuId = $existing->level_two_menu_id;
            DB::table('level_two_menuses')->where('level_two_menu_id', $menuId)->update($values);
            echo "✓ Menu item 'Manage Contracts': {$existing->level_two_menu_link} -> contracts.index\n";
        } else {
            DB::table('level_two_menuses')->insert($values + [
                'level_two_menu_id' => $menuId,
                'level_two_menu_created_at' => now(),
            ]);
            echo "✓ Menu item 'Manage Contracts' created\n";
        }

        // Hide (not delete) any other item that opens Contract Versions. The
        // page itself still works at /sac/contract.
        $others = DB::table('level_two_menuses')
            ->where('level_two_menu_id', '<>', $menuId)
            ->where('level_two_menu_status', 1)
            ->get()
            ->filter(function ($m) {
                $link = trim((string) $m->level_two_menu_link);
                return $link === 'contract.index'
                    || trim((string) parse_url($link, PHP_URL_PATH), '/') === 'sac/contract';
            });
        foreach ($others as $m) {
            DB::table('level_two_menuses')->where('level_two_menu_id', $m->level_two_menu_id)->update(['level_two_menu_status' => 0]);
            echo "✓ Hidden from the sidebar: '{$m->level_two_common_name}' ({$m->level_two_menu_link}, ID {$m->level_two_menu_id})\n";
        }

        echo "\n✓ All changes completed successfully!\n";
        echo "⚠ Remember to run: php artisan permission:cache-reset\n";
    }
}
