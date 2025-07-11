<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFilesToBookingInquiries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
           $table->string('registrationCertificate')->nullable();
           $table->string('companyProfile')->nullable();
           $table->longText('moreDescription')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            //
        });
    }
}
