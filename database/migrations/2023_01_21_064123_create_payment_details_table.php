<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentDetailsTable extends Migration
{
    /**
     * Run the migrations. 'payment_id','advice_note_id','control_number','
     * receipt','bank_receipt','gateway_receipt','amount_paid','currency','trans_date','bank_account'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_details', function (Blueprint $table) {
            Schema::dropIfExists('payment_details');
            $table->uuid('payment_id')->primary();
            $table->string('in_fair_invoice_id')->nullable();
            $table->string('off_fair_invoice_id')->nullable();
            $table->foreign('in_fair_invoice_id')->references('advice_note_id')->on('advice_notes')->onDelete('RESTRICT');
            $table->foreign('off_fair_invoice_id')->references('off_fair_advice_note_id')->on('off_fair_advice_notes')->onDelete('RESTRICT');
            $table->string('control_number');
            $table->string('receipt');
            $table->string('bank_receipt');
            $table->string('gateway_receipt');
            $table->string('amount_paid');
            $table->string('currency');
            $table->string('trans_date');
            $table->string('bank_account');
            $table->timestamp('payment_made_on')->useCurrent();
            $table->timestamp('payment_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_details');
    }
}
