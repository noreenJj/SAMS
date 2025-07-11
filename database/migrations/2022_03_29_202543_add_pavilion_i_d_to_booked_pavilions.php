<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPavilionIDToBookedPavilions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booked_pavilions', function (Blueprint $table) {
            //
            $table->string('pavilionID');
            $table->foreign('pavilionID')->references('pavilionID')->on('pavilions')->onDelete('cascade');
            $table->string('waiting_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booked_pavilions', function (Blueprint $table) {
            //
            $table->dropColumn('pavilionID');
            $table->dropColumn('waiting_time');
        });
    }
}
