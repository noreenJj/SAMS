<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdviceNoteIdToOffFairBookingParticulars extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_booking_particulars', function (Blueprint $table) {
            //
            $table->string('advice_note_id');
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
        Schema::table('off_fair_booking_particulars', function (Blueprint $table) {
            //
        });
    }
}
