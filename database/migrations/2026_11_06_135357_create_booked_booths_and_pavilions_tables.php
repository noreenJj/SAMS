<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booked_booths')) {
            Schema::create('booked_booths', function (Blueprint $table) {
                $table->string('bookingID')->primary();
                $table->string('boothID')->index();
                $table->string('userID')->index();
                $table->string('companyID')->index();
                $table->string('exhibition_year');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
                $table->string('advice_note_id')->nullable()->index();
                $table->string('booking_status')->nullable();
            });
        }

        if (!Schema::hasTable('booked_pavilions')) {
            Schema::create('booked_pavilions', function (Blueprint $table) {
                $table->string('bookingID')->primary();
                $table->string('userID')->index();
                $table->string('companyID')->index();
                $table->string('pavilionID')->index();
                $table->string('exhibition_year');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
                $table->string('advice_note_id')->nullable()->index();
                $table->string('booking_status', 20)->default('ACTIVE');
                $table->index(['pavilionID', 'exhibition_year', 'booking_status'], 'booked_pavilions_space_event_status');
                $table->string('transferStatus')->default('UNTRANSFERED');
                $table->string('oldPavilionId')->nullable();
                $table->string('transferredBy')->nullable();
                $table->string('transferApprovedBy')->nullable();
                $table->longText('transferReasons')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('booked_booths');
        Schema::dropIfExists('booked_pavilions');
    }
};