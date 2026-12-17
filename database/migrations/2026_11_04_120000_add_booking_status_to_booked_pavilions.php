<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A paid booking can be put on hold and its space released to another client without
 * deleting the row. Existing rows become ACTIVE, so nothing that reads the table changes.
 *
 * booking_movements has no foreign key on purpose: cancelling an invoice still deletes
 * unreleased booked_pavilions rows, and the history must survive that, not block it.
 */
class AddBookingStatusToBookedPavilions extends Migration
{
    public function up()
    {
        Schema::table('booked_pavilions', function (Blueprint $table) {
            $table->string('booking_status', 20)->default('ACTIVE')->after('advice_note_id');
            $table->index(['pavilionID', 'exhibition_year', 'booking_status'], 'booked_pavilions_space_event_status');
        });

        Schema::create('booking_movements', function (Blueprint $table) {
            $table->uuid('movement_id')->primary();
            $table->string('booking_id');
            $table->string('action', 20);           // ON_HOLD, REINSTATED, RELEASED
            $table->string('from_status', 20);
            $table->string('to_status', 20);
            $table->string('reason_type', 30)->nullable();
            $table->text('reason');
            $table->string('reference')->nullable(); // letter or decision reference
            $table->string('document_path')->nullable();
            $table->string('done_by');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['booking_id', 'created_at']);
            $table->index('reference');
        });
    }

    public function down()
    {
        Schema::dropIfExists('booking_movements');
        Schema::table('booked_pavilions', function (Blueprint $table) {
            $table->dropIndex('booked_pavilions_space_event_status');
            $table->dropColumn('booking_status');
        });
    }
}
