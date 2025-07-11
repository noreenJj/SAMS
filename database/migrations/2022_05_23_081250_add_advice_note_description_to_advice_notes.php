<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdviceNoteDescriptionToAdviceNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('advice_notes', function (Blueprint $table) {
            //
            $table->string('advice_note_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advice_notes', function (Blueprint $table) {
            //
            $table->dropIfExists('advice_note_description');
        });
    }
}
