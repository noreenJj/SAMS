<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExhibitionYearToBookedSponsorshipPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booked_sponsorship_packages', function (Blueprint $table) {
            //
            $table->string('exhibition_year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booked_sponsorship_packages', function (Blueprint $table) {
            //
            $table->dropIfExists('exhibition_year');
        });
    }
}
