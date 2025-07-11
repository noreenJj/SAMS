<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedSponsorshipPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_sponsorship_packages', function (Blueprint $table) {
            $table->uuid('booking_id')->primary();
            $table->foreignUuid('customer_id')->references('companyID')->on('companies')->onDelete('cascade');
            $table->foreignUuid('package_id')->references('package_id')->on('sponsorship_packages')->onDelete('cascade');
            $table->foreignUuid('approved_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->timestamp('created_at')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('booked_sponsorship_packages');
    }
}
