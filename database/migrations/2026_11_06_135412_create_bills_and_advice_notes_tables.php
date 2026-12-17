<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('advice_notes')) {
            Schema::create('advice_notes', function (Blueprint $table) {
                $table->string('advice_note_id')->primary();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('exhibition_year')->nullable();
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->decimal('amount_paid', 15, 2)->default(0);
                $table->decimal('balance', 15, 2)->default(0);
                $table->string('payment_status')->default('UNPAID');
                $table->string('currency')->default('TZS');
                $table->string('status')->default('PENDING');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('bills')) {
            Schema::create('bills', function (Blueprint $table) {
                $table->uuid('bill_id')->primary();
                $table->uuid('customer_id')->index();
                $table->uuid('advice_note_id')->index();
                $table->uuid('approved_by')->index();
                $table->string('control_number')->nullable()->unique();
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->decimal('amount_paid', 15, 2)->default(0);
                $table->decimal('balance', 15, 2)->default(0);
                $table->string('payment_status');
                $table->timestamp('bill_created_at')->useCurrent();
                $table->timestamp('bill_updated_at')->nullable();
                $table->string('currency')->nullable();
                $table->string('sp_invoice_no')->nullable()->unique();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('bills');
        Schema::dropIfExists('advice_notes');
    }
};