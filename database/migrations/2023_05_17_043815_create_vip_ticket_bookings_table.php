<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVipTicketBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vip_ticket_bookings', function (Blueprint $table) {
           Schema::dropIfExists('vip_ticket_bookings');
           $table->uuid('ticket_booking_id')->primary();
           $table->foreignUuid('booked_package')->references('vip_package_id')->on('vip_ticket_packages')->onDelete('RESTRICT');
           $table->double('ticket_amount',20,2);
           $table->string('currency')->nullable();
           $table->string('gfs_code_mapping'); // enabling Payment Mapping in Billing System
           $table->string('customer_name');
           $table->string('email_address')->nullable();
           $table->string('phone_number');
           $table->string('sp_customer_no')->nullable();
           $table->string('sp_invoice_no')->nullable();
           $table->string('control_number')->nullable()->unique();
           $table->string('payment_deadline');
           $table->double('amount_paid',20,2)->nullable()->default(0);
           $table->string('ticket_issued')->unique()->nullable();
           $table->integer('ticket_status')->nullable();
           $table->timestamp('ticket_issued_on')->nullable();
           $table->timestamp('ticket_booked_on')->useCurrent();
           $table->timestamp('ticket_updated_on')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vip_ticket_bookings');
    }
}
