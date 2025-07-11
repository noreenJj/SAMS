<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradePromotionEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * 
     * '','','','',
        '','','','',
        '','','','',
        '','','','',
        '','','',''
     * @return void
     */
    public function up()
    {
        Schema::create('trade_promotion_events', function (Blueprint $table) {
            Schema::dropIfExists('trade_promotion_events');
            $table->uuid('tradeEventId')->primary();
            $table->foreignUuid('tradeEventType')->references('eventTypeId')->on('promotion_event_types')->onDelete('RESTRICT');
            $table->foreignUuid('eventApplicationId')->references('applicationId')->on('e_permit_applications')->onDelete('RESTRICT');
            $table->longText('eventTitle')->nullable();
            $table->longText('eventTheme')->nullable();
            $table->longText('eventObjectives')->nullable();
            $table->longText('productExhibited')->nullable();
            $table->string('startFrom')->nullable();
            $table->string('endDate')->nullable();
            $table->float('localParticipants',20,2)->default(0)->nullable();
            $table->float('foreignParticipants',20,2)->default(0)->nullable();
            $table->string('MOFAttachment')->nullable();
            $table->float('entryFee',20,2)->default(0)->nullable();
            $table->float('estimateExpenditure',20,2)->default(0)->nullable();
            $table->string('eventWebsite')->nullable();
            $table->longText('venueAddress')->nullable();
            $table->timestamp('eventCreatedAt')->useCurrent();
            $table->string('venueCoordinates')->nullable();
            $table->string('typeOfBuilding')->nullable();
            $table->string('venueOwner')->nullable();
            $table->string('venueOwnerAddress')->nullable();
            $table->float('venueSize',20,2)->default(0)->nullable();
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
        Schema::dropIfExists('trade_promotion_events');
    }
}
