<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceConfigurationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_configurations', function (Blueprint $table) {
            $table->uuid('trackingId')->primary();
            $table->string('referenceId');
            $table->string('configurationName');
            $table->string('configDescription')->nullable();
            $table->float('configCost',20,2);
            $table->foreignUuid('eventId')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->timestamp('createdAt')->useCurrent();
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
        Schema::dropIfExists('price_configurations');
    }
}
