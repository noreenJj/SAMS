<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeadlineStatusToAdviceNoteDeadlines extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('advice_note_deadlines', function (Blueprint $table) {
            //
            $table->string('deadline_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advice_note_deadlines', function (Blueprint $table) {
            //
            $table->dropIfExists('deadline_date');
        });
    }
}
