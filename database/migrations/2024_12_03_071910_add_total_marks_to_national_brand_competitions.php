<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalMarksToNationalBrandCompetitions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('national_brand_competitions', function (Blueprint $table) {
            $table->float('totalMarks',20,2)->default(0)->nullable();
            $table->float('averageMarks',20,2)->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('national_brand_competitions', function (Blueprint $table) {
            //
        });
    }
}
