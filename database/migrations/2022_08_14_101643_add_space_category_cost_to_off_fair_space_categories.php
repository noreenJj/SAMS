<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpaceCategoryCostToOffFairSpaceCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_space_categories', function (Blueprint $table) {
            //
            $table->string('space_category_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('off_fair_space_categories', function (Blueprint $table) {
            //
            $table->dropIfExists('space_category_cost');
        });
    }
}
