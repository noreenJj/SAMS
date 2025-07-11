<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransferStatusToBookedPavilions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booked_pavilions', function (Blueprint $table) {
            $table->integer('transferStatus')->default(0)->nullable();
            $table->string('oldPavilionId')->nullable();
            $table->string('transferredBy')->nullable();
            $table->string('transferApprovedBy')->nullable();
            $table->longText('transferReasons')->nullable();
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
        });
    }
}
