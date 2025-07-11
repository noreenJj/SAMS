<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrefairSeminarFeedBacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prefair_seminar_feed_backs', function (Blueprint $table) {
            $table->uuid('feedbackId')->primary();
            $table->string('programName');
            $table->longText('attendeeFeedback');
            $table->string('saticifactionLevel');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prefair_seminar_feed_backs');
    }
}
