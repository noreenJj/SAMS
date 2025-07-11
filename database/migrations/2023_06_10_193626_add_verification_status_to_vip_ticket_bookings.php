<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVerificationStatusToVipTicketBookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vip_ticket_bookings', function (Blueprint $table) {
           $table->integer('verification_status')->default(0)->nullable();
           $table->integer('invoice_status')->default(1)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vip_ticket_bookings', function (Blueprint $table) {
            //
        });
    }
}
