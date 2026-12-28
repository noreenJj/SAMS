<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Booking transfer, hold, and release still record each step in booking_movements.
 * The table was dropped with the SAC Features cleanup, so those pages fail on load.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_movements')) {
            return;
        }

        Schema::create('booking_movements', function (Blueprint $table) {
            $table->uuid('movement_id')->primary();
            $table->string('booking_id');
            $table->string('action', 30);
            $table->string('from_status', 20);
            $table->string('to_status', 20);
            $table->string('from_space')->nullable();
            $table->string('to_space')->nullable();
            $table->decimal('space_fee_covered', 15, 2)->nullable();
            $table->string('currency', 10)->nullable();
            $table->decimal('extra_amount', 15, 2)->nullable();
            $table->string('extra_invoice_id')->nullable();
            $table->string('reason_type', 30)->nullable();
            $table->text('reason');
            $table->string('reference')->nullable();
            $table->string('done_by');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['booking_id', 'created_at']);
            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_movements');
    }
};
