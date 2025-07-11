<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropOffFairSpaceIdToOffFairSpaces extends Migration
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
            $table->string('space_size')->nullable();
            $table->string('space_name');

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
