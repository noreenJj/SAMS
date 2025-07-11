<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProducedTicketsTable extends Migration
{
    /**
     * Run the migrations.'','','','','',''
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produced_tickets', function (Blueprint $table) {
            Schema::dropIfExists('produced_tickets');
            $table->uuid('ticketId')->primary();
            $table->foreignUuid('packageId')->references('vip_package_id')->on('vip_ticket_packages')->onDelete('RESTRICT');
            $table->string('requestNo');
            $table->string('plateNumber')->nullable();
            $table->foreignUuid('bookingId')->references('ticket_booking_id')->on('vip_ticket_bookings')->onDelete('RESTRICT');
            $table->string('ticketNo')->unique();
            $table->integer('ticketStatus')->default(1)->comment('0=used,1=Active,2=Blocked');
            $table->integer('scanCount')->default(0)->nullable();
            $table->string('lastScanTime')->nullable();
            $table->timestamp('ticketDate')->useCurrent();
            $table->timestamp('ticketUpdateOn')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produced_tickets');
    }
}
