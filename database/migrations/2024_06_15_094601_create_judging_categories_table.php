<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJudgingCategoriesTable extends Migration
{
    /**
     * Run the migrations.'','categoryName','descriptions'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('judging_categories', function (Blueprint $table) {
            $table->string('categoryId')->primary();
            $table->string('categoryName')->unique();
            $table->longText('description')->nullable();
            $table->integer('categoryStatus')->default(1)->nullable();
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
        Schema::dropIfExists('judging_categories');
    }
}
