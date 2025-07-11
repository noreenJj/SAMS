<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairBookingParticularsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_booking_particulars', function (Blueprint $table) {
            Schema::dropIfExists('off_fair_booking_particulars');
            $table->uuid('particular_id')->primary();
            $table->string('particular_name');
            $table->string('particular_amount');
            $table->string('type_of_currency');
            $table->string('particular_quantity');
            $table->string('vat');
            $table->foreignUuid('particulars_approved_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->timestamp('particular_created_at')->useCurrent();
            $table->timestamp('particular_updated_at')->useCurrentOnUpdate()->nullable();
            $table->foreignUuid('advice_note_id')->references('off_fair_advice_note_id')->on('off_fair_advice_notes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_booking_particulars');
    }
}
