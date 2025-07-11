<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_bills', function (Blueprint $table) {
            Schema::dropIfExists('off_fair_bills');
            $table->uuid('bill_id')->primary();
            $table->foreignUuid('customer_id')->references('customer_id')->on('off_fair_customers')->onDelete('RESTRICT');
            $table->foreignUuid('advice_note_id')->references('off_fair_advice_note_id')->on('off_fair_advice_notes')->onDelete('RESTRICT');
            $table->foreignUuid('approved_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('control_number')->unique()->nullable();
            $table->string('total_amount');
            $table->string('amount_paid')->default(0);
            $table->string('payment_status');
            $table->timestamp('bill_created_at')->useCurrent();
            $table->timestamp('bill_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_bills');
    }
}
