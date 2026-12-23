<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $menuId = '22222222-2222-2222-2222-222222222222';

        if (Schema::hasTable('level_two_menuses')) {
            DB::table('level_two_menuses')->where('upper_level_id', $menuId)->delete();
            DB::table('level_two_menuses')
                ->whereIn('level_two_menu_link', ['map.index', 'map.search', 'map.qrcode'])
                ->delete();
        }

        if (Schema::hasTable('level_one_menuses')) {
            DB::table('level_one_menuses')
                ->where('level_one_menu_id', $menuId)
                ->orWhere('level_one_common_name', 'SAC Map & Search')
                ->delete();
        }

        Schema::dropIfExists('map_routes');
        Schema::dropIfExists('map_waypoints');

        if (Schema::hasTable('booths')) {
            Schema::table('booths', function (Blueprint $table) {
                $drops = [];
                foreach (['map_x', 'map_y', 'nearest_waypoint_id'] as $column) {
                    if (Schema::hasColumn('booths', $column)) {
                        $drops[] = $column;
                    }
                }
                if ($drops !== []) {
                    $table->dropColumn($drops);
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('map_waypoints')) {
            Schema::create('map_waypoints', function (Blueprint $table) {
                $table->increments('id');
                $table->string('code', 50)->unique();
                $table->string('name');
                $table->string('type')->nullable();
                $table->text('description')->nullable();
                $table->decimal('map_x', 8, 2)->nullable();
                $table->decimal('map_y', 8, 2)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('nearest_booth_id')->nullable();
                $table->string('qr_image_path')->nullable();
                $table->boolean('is_active')->default(1);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('map_routes')) {
            Schema::create('map_routes', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('from_waypoint_id');
                $table->unsignedInteger('to_waypoint_id');
                $table->decimal('distance_meters', 10, 2)->nullable();
                $table->integer('walk_time_seconds')->nullable();
                $table->boolean('is_bidirectional')->default(1);
                $table->string('notes')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (Schema::hasTable('booths')) {
            Schema::table('booths', function (Blueprint $table) {
                if (!Schema::hasColumn('booths', 'map_x')) {
                    $table->decimal('map_x', 8, 2)->nullable();
                }
                if (!Schema::hasColumn('booths', 'map_y')) {
                    $table->decimal('map_y', 8, 2)->nullable();
                }
                if (!Schema::hasColumn('booths', 'nearest_waypoint_id')) {
                    $table->unsignedInteger('nearest_waypoint_id')->nullable();
                }
            });
        }
    }
};
