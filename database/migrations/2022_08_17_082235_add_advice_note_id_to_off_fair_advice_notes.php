<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdviceNoteIdToOffFairAdviceNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_advice_notes', function (Blueprint $table) {
            //
            $table->string('advice_note_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('off_fair_advice_notes', function (Blueprint $table) {
            //
            $table->dropIfExists('advice_note_id');
        });
    }
}
