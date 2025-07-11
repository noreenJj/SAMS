<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpaceCategoryToOffFairSpaces extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_spaces', function (Blueprint $table) {
            //
            $table->foreignUuid('space_category')->references('space_category_id')->on('off_fair_space_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('off_fair_spaces', function (Blueprint $table) {
            //
            $table->dropIfExists('space_category');
        });
    }
}
