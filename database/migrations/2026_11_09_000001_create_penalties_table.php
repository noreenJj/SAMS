<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('penalties')) {
            return;
        }

        Schema::create('penalties', function (Blueprint $table) {
            $table->uuid('penalty_id')->primary();
            $table->string('companyID')->nullable();
            $table->string('bookingID')->nullable();
            $table->string('event_id')->nullable();
            $table->string('penalty_type'); // LATE_PAYMENT, NO_SHOW, DAMAGE, RULE_VIOLATION, OTHER
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('currency', 10)->default('TZS');
            $table->string('payment_reference')->nullable(); // GePG control number
            $table->string('status')->default('PENDING'); // PENDING, PAID, WAIVED, CANCELLED
            $table->string('issued_by')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('waived_at')->nullable();
            $table->text('waiver_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penalties');
    }
};