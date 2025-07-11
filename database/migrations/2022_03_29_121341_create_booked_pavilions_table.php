<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedPavilionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_pavilions', function (Blueprint $table) {
            $table->string('bookingID')->primary();
            $table->string('companyID');
            $table->foreign('companyID')->references('companyID')->on('companies')->onDelete('cascade');
            $table->string('userID');
            $table->foreign('userID')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('bookingStatus');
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
        Schema::dropIfExists('booked_pavilions');
    }
}
