<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $menuId = '44444444-4444-4444-4444-444444444444';

        if (Schema::hasTable('level_two_menuses')) {
            DB::table('level_two_menuses')->where('upper_level_id', $menuId)->delete();
            DB::table('level_two_menuses')
                ->where('level_two_menu_link', 'like', 'exhibitor.b2b.%')
                ->delete();
        }

        if (Schema::hasTable('level_one_menuses')) {
            DB::table('level_one_menuses')
                ->where('level_one_menu_id', $menuId)
                ->orWhere('level_one_common_name', 'B2B Networking')
                ->delete();
        }

        Schema::dropIfExists('b2b_notifications');
        Schema::dropIfExists('b2b_meeting_requests');
        Schema::dropIfExists('b2b_subscriptions');
        Schema::dropIfExists('company_sectors');

        if (Schema::hasTable('permissions')) {
            $permissionNames = [
                'access-exhibitor-b2b',
                'Access Exhibitor B2B',
                'view-b2b-networking-menu',
                'View B2B Networking Menu',
                'view-analytics-submenu',
                'view-dashboard-submenu',
                'view-find-partners-submenu',
                'view-my-b2b-profile-submenu',
                'view-my-meetings-submenu',
                'view-my-subscription-submenu',
                'view-notifications-submenu',
                'view-subscription-plans-submenu',
            ];

            $permissionIds = DB::table('permissions')
                ->whereIn('name', $permissionNames)
                ->pluck('id');

            if ($permissionIds->isNotEmpty()) {
                if (Schema::hasTable('role_has_permissions')) {
                    DB::table('role_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                }
                if (Schema::hasTable('model_has_permissions')) {
                    DB::table('model_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                }
                DB::table('permissions')->whereIn('id', $permissionIds)->delete();
            }
        }
    }

    public function down(): void
    {
        // B2B Networking tables, menu records, and permissions are not restored automatically.
    }
};
