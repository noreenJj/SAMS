<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSpaceCategoryCostToOffFairSpaces extends Migration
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
            $table->dropColumn('average_population');
            $table->string('space_category_cost')->nullable();
            $table->foreign('space_category_cost')->references('space_size_category_cost_id')->on('space_size_category_costs')->onDelete('cascade');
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
        });
    }
}
