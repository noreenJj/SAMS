<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEventToPavilions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pavilions', function (Blueprint $table) {
            //
            $table->string('event')->nullable();
            $table->foreign('event')->references('event_id')->on('events')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pavilions', function (Blueprint $table) {
            //
        });
    }
}
