<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillsTable extends Migration
{
    /**
     * Run the migrations.
     *'bill_id','customer_id','advice_note_id','control_number', 'total_amount','amount_paid','payment_status'
     * @return void
     */
    public function up()
    {
        Schema::create('bills', function (Blueprint $table) {
            Schema::dropIfExists('bills');
            $table->uuid('bill_id')->primary();
            $table->foreignUuid('customer_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('advice_note_id')->references('advice_note_id')->on('advice_notes')->onDelete('RESTRICT');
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
        Schema::dropIfExists('bills');
    }
}
