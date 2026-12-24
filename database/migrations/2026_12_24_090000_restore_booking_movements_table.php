<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * An earlier version of 2026_12_23_152000_remove_sac_features_menu dropped booking_movements,
 * which holds, releases and transfers still use. Databases that ran it get the table back here.
 * Where the table still exists, nothing changes.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booking_movements')) {
            Schema::create('booking_movements', function (Blueprint $table) {
                $table->uuid('movement_id')->primary();
                $table->string('booking_id');
                $table->string('action', 20); // ON_HOLD, REINSTATED, RELEASED, TRANSFER_...
                $table->string('from_status', 20);
                $table->string('to_status', 20);
                $table->string('reason_type', 30)->nullable();
                $table->text('reason');
                $table->string('reference')->nullable(); // letter or decision reference
                $table->string('done_by');
                $table->timestamp('created_at')->useCurrent();
                $table->string('from_space')->nullable();
                $table->string('to_space')->nullable();
                $table->decimal('space_fee_covered', 15, 2)->nullable();
                $table->string('currency', 10)->nullable();
                $table->decimal('extra_amount', 15, 2)->nullable();
                $table->string('extra_invoice_id')->nullable();
                $table->index(['booking_id', 'created_at']);
                $table->index('reference');
            });
        }

        // The Map Editor links booths to waypoints with this column.
        if (Schema::hasTable('booths') && !Schema::hasColumn('booths', 'nearest_waypoint_id')) {
            Schema::table('booths', function (Blueprint $table) {
                $table->unsignedInteger('nearest_waypoint_id')->nullable();
            });
        }
    }

    public function down()
    {
        // Kept on purpose: the table may hold records.
    }
};
