<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCanceledAdviceNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('canceled_advice_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('advice_note_id')->references('advice_note_id')->on('advice_notes')->onDelete('cascade');
            $table->foreignUuid('canceled_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('reasons');
            $table->timestamp('canceled_at')->current();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('canceled_advice_notes');
    }
}
