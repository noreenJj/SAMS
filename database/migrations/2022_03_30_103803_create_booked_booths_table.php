<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedBoothsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_booths', function (Blueprint $table) {
            $table->string('bookingID')->primary();
            $table->string('boothID');
            $table->string('userID');
            $table->foreign('boothID')->references('boothID')->on('booths')->onDelete('cascade');
            $table->foreign('userID')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('waiting_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('booked_booths');
    }
}
