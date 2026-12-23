<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Where each waypoint (QR code) is on the new ground map. The older map_x and
 * map_y are percentages of the old picture and stay as they are.
 *
 * The two tables were first made by hand on one server, so make them where they are missing.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('map_waypoints')) {
            Schema::create('map_waypoints', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name');
                $table->string('type', 20);
                $table->text('description')->nullable();
                $table->decimal('map_x', 6, 2)->default(50);
                $table->decimal('map_y', 6, 2)->default(50);
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(999);
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('map_routes')) {
            Schema::create('map_routes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('from_waypoint_id');
                $table->unsignedBigInteger('to_waypoint_id');
                $table->decimal('distance_meters', 8, 2);
                $table->integer('walk_time_seconds');
                $table->boolean('is_bidirectional')->default(true);
                $table->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasColumn('map_waypoints', 'ground_x')) {
            Schema::table('map_waypoints', function (Blueprint $table) {
                $table->decimal('ground_x', 8, 2)->nullable();
                $table->decimal('ground_y', 8, 2)->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('map_waypoints', 'ground_x')) {
            Schema::table('map_waypoints', function (Blueprint $table) {
                $table->dropColumn(['ground_x', 'ground_y']);
            });
        }
    }
};
