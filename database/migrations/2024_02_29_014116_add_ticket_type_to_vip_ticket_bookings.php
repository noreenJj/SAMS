<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTicketTypeToVipTicketBookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vip_ticket_bookings', function (Blueprint $table) {
            $table->longText('ticketDescription')->nullable();
            $table->string('TicketTitle')->nullable();
            $table->integer('ticketType')->nullable()->comment('1=Normal,2=VIP');
            $table->string('visitDate')->nullable();
            $table->string('plateNumber')->nullable();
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
