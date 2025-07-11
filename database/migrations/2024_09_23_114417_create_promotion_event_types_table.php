<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromotionEventTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promotion_event_types', function (Blueprint $table) {
            Schema::dropIfExists('promotion_event_types');
            $table->uuid('eventTypeId')->primary();
            $table->string('promotionEventTypeName');
            $table->longText('promotionEventTypeDescription')->nullable();
            $table->string('eventTypePoster')->nullable();
            $table->integer('typeStatus')->default(1)->nullable();
            $table->timestamp('eventTypeDate')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('promotion_event_types');
    }
}
