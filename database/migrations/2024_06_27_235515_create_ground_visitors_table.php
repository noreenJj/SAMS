<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroundVisitorsTable extends Migration
{
    /**
     * Run the migrations.'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ground_visitors', function (Blueprint $table) {
            $table->uuid('countId')->primary();
            $table->integer('countType')->comment('1=Adult,2=Child,3=Car');
            $table->integer('totalCount');
            $table->string('countDate');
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
        Schema::dropIfExists('ground_visitors');
    }
}
