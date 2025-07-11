<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairAdviceNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_advice_notes', function (Blueprint $table) {
            $table->uuid('off_fair_advice_note_id')->primary();
            $table->string('off_fair_advice_note_deadline')->nullable();
            $table->foreignUuid('advice_note_generated_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->foreignUuid('advice_note_owned_by')->references('customer_id')->on('off_fair_customers')->onDelete('cascade');
            $table->string('off_fair_advice_note_status');
            $table->string('advice_note_id');
            $table->timestamp('advice_note_created_at')->useCurrent();
            $table->timestamp('advice_note_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_advice_notes');
    }
}
