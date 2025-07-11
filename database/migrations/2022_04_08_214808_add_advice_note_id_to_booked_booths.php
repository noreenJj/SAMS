<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdviceNoteIdToBookedBooths extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booked_booths', function (Blueprint $table) {
            //
            $table->string('advice_note_id');
            $table->foreign('advice_note_id')->references('advice_note_id')->on('advice_notes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booked_booths', function (Blueprint $table) {
            //
            $table->dropColumn('advice_note_id');
        });
    }
}
