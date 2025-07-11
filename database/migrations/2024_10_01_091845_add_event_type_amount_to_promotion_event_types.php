<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEventTypeAmountToPromotionEventTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('promotion_event_types', function (Blueprint $table) {
            $table->float('eventTypeAmountUsd',20,2)->default(0)->nullable();
            $table->float('eventTypeAmountTzs',20,2)->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('promotion_event_types', function (Blueprint $table) {
            //
        });
    }
}
