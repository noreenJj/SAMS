<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOffFairSpaceIdToOffFairSpaces extends Migration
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
            $table->foreignUuid('off_fair_space_id')->references('pavilionID')->on('pavilions')->onDelete('cascade');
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
            $table->dropIfExists('off_fair_space_is');
        });
    }
}
