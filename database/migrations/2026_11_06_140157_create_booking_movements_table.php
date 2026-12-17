<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booking_movements')) {
            Schema::create('booking_movements', function (Blueprint $table) {
                $table->uuid('movement_id')->primary();
                $table->string('bookingID')->nullable()->index();
                $table->string('companyID')->nullable()->index();
                $table->string('from_location')->nullable();
                $table->string('to_location')->nullable();
                $table->string('from_type')->nullable(); // BOOTH, PAVILION, OPEN_AREA
                $table->string('to_type')->nullable();
                $table->string('movement_type'); // ALLOCATED, RELOCATED, SUSPENDED, RELEASED, RE_ALLOCATED
                $table->text('reason')->nullable();
                $table->uuid('moved_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('booking_movements');
    }
};