<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromotionEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promotion_events', function (Blueprint $table) {
            Schema::dropIfExists('promotion_events');
            $table->string('eventId')->primary();
            $table->string('eventNumber')->unique();
            $table->string('eventTitle');
            $table->string('eventParticipants');
            $table->string('startFrom');
            $table->string('endTo');
            $table->integer('eventStatus')->default(0)->nullable();
            $table->string('eventPoster')->nullable();
            $table->longText('eventDescription');
            $table->dateTime('registrationDeadline')->nullable();
            $table->timestamp('eventCreatedAt')->useCurrent();
            $table->timestamp('eventUpdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('promotion_events');
    }
}
