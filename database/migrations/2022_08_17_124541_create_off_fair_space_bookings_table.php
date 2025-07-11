<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairSpaceBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_space_bookings', function (Blueprint $table) {
            $table->uuid('off_fair_booking_id')->primary();
            $table->foreignUuid('off_fair_space_id')->references('space_id')->on('off_fair_spaces')->onDelete('cascade');
            $table->foreignUuid('space_booked_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->foreignUuid('off_fair_customer_id')->references('customer_id')->on('off_fair_customers')->onDelete('cascade');
            $table->foreignUuid('advice_note_id')->nullable();
            $table->foreign('advice_note_id')->references('off_fair_advice_note_id')->on('off_fair_advice_notes')->onDelete('cascade');
            $table->timestamp('booking_created_at')->useCurrent();
            $table->timestamp('booking_updated_at')->useCurrentOnUpdate()->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignUuid('customer_activity')->references('activity_id')->on('off_fair_activities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_space_bookings');
    }
}
