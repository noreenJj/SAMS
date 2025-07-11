<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpaceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('space_categories', function (Blueprint $table) {
            $table->string('category_id')->primary();
            $table->string('user_id');
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('conner_booth_cost');
            $table->string('normal_booth_cost');
            $table->string('raw_booth_cost');
            $table->string('type_of_currency');
            $table->timestamp('created_at')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('space_categories');
    }
}
