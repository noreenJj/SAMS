<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedUtilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_utilities', function (Blueprint $table) {
            Schema::dropIfExists('booked_utilities');
            $table->uuid('utility_booking_id')->primary();
            $table->foreignUuid('booked_utility_id')->references('utility_id')->on('off_fair_utilities')->onDelete('cascade');
            $table->foreignUuid('booked_by')->references('customer_id')->on('off_fair_customers')->onDelete('cascade');
            $table->foreignUuid('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->timestamp('booking_date')->useCurrent();
            $table->timestamp('booking_updated_at')->useCurrentOnUpdate()->nullable();
            $table->string('booking_status');
            $table->string('advice_note_id')->nullable();
            $table->foreign('advice_note_id')->references('off_fair_advice_note_id')->on('off_fair_advice_notes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('booked_utilities');
    }
}
