<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAreaDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('area_distributions', function (Blueprint $table) {
            $table->uuid('distributionId')->primary();
            $table->string('spaceId');
            $table->foreignUuid('participants')->references('sectorID')->on('sectors')->onDelete('RESTRICT');
            $table->timestamp('createdAt')->useCurrent();
            $table->timestamp('apdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('area_distributions');
    }
}
