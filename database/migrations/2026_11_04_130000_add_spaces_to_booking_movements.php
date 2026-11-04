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
        Schema::table('booking_movements', function (Blueprint $table) {
            $table->string('from_space')->nullable()->after('to_status');
            $table->string('to_space')->nullable()->after('from_space');
            $table->decimal('space_fee_covered', 15, 2)->nullable()->after('to_space');
            $table->string('currency', 10)->nullable()->after('space_fee_covered');
            $table->decimal('extra_amount', 15, 2)->nullable()->after('currency');
            $table->string('extra_invoice_id')->nullable()->after('extra_amount');
        });
    }

    public function down()
    {
        Schema::table('booking_movements', function (Blueprint $table) {
            $table->dropColumn(['from_space', 'to_space', 'space_fee_covered', 'currency', 'extra_amount', 'extra_invoice_id']);
        });
    }
}
