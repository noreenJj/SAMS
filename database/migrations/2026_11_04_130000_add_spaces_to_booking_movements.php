<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Relocation history. booked_pavilions.oldPavilionId only remembers the last move, so
 * every move is also recorded here with the space it left and the space it went to.
 *
 * space_fee_covered is the highest space price this booking has already been charged for.
 * A client who moves to a cheaper space and later to a dearer one only pays above that.
 */
class AddSpacesToBookingMovements extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booking_movements')) {
            return;
        }

        Schema::table('booking_movements', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_movements', 'from_space')) {
                $table->string('from_space')->nullable();
            }
            if (!Schema::hasColumn('booking_movements', 'to_space')) {
                $table->string('to_space')->nullable();
            }
            if (!Schema::hasColumn('booking_movements', 'space_fee_covered')) {
                $table->decimal('space_fee_covered', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('booking_movements', 'currency')) {
                $table->string('currency', 10)->nullable();
            }
            if (!Schema::hasColumn('booking_movements', 'extra_amount')) {
                $table->decimal('extra_amount', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('booking_movements', 'extra_invoice_id')) {
                $table->string('extra_invoice_id')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('booking_movements', function (Blueprint $table) {
            $table->dropColumn(['from_space', 'to_space', 'space_fee_covered', 'currency', 'extra_amount', 'extra_invoice_id']);
        });
    }
}
