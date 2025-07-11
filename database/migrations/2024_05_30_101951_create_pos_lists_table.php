<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosListsTable extends Migration
{
    /**
     * Run the migrations.'posId','posName','posDescription','posStatus'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pos_lists', function (Blueprint $table) {
            Schema::dropIfExists('pos_lists');
            $table->uuid('posId')->primary();
            $table->string('posName')->unique();
            $table->string('posDescription')->nullable();
            $table->integer('posStatus')->default(1)->nullable();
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
        Schema::dropIfExists('pos_lists');
    }
}
