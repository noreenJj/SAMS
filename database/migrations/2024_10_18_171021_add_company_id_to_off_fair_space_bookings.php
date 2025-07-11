<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyIdToOffFairSpaceBookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_space_bookings', function (Blueprint $table) {
            $table->dropForeign(['off_fair_customer_id']);
            $table->integer('durationCount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('off_fair_space_bookings', function (Blueprint $table) {
            //
        });
    }
}
