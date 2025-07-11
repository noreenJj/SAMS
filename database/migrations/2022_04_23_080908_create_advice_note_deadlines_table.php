<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdviceNoteDeadlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advice_note_deadlines', function (Blueprint $table) {
            $table->string('deadline_id')->primary();
            $table->string('user_id');
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('advice_note_id');
            $table->foreign('advice_note_id')->references('advice_note_id')->on('advice_notes')->onDelete('cascade');
            $table->string('deadline_date');
            $table->timestamp('deadline_set_at')->current();
            $table->timestamp('deadline_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advice_note_deadlines');
    }
}
