<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('b2b_subscriptions')) {
            return;
        }

        Schema::create('b2b_subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('companyID');
            $table->string('event_id')->nullable();
            $table->string('tier'); // BASIC, PREMIUM, ENTERPRISE
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('currency', 10)->default('TZS');
            $table->string('payment_status')->default('PENDING'); // PENDING, PAID, EXPIRED
            $table->string('payment_reference')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('b2b_subscriptions');
    }
};