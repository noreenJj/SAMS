<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingInquiriesTable extends Migration
{
    /**
     * Run the migrations.
     * ''
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booking_inquiries', function (Blueprint $table) {
            Schema::dropIfExists('booking_inquiries');
            $table->uuid('enquiryId')->primary();
            $table->string('enquiryNo')->unique();
            $table->string('companyName');
            $table->string('companyEmail');
            $table->string('companyPhone');
            $table->longText('products');
            $table->longText('spaceCategory')->nullable();
            $table->string('country');
            $table->integer('experienceStatus')->default(0)->nullable();
            $table->integer('inquiryStatus')->default(0)->nullable();
            $table->longText('equiryFeedBack')->nullable();
            $table->foreignUuid('eventId')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->timestamp('registeredAt')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('booking_inquiries');
    }
}
