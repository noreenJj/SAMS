<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransferedToPaymentDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payment_details', function (Blueprint $table) {
            $table->integer('is_transfered')->default(0)->nullable();
            $table->string('old_invoice')->nullable();
            $table->string('transfered_by')->nullable();
            $table->foreign('transfered_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('approved_by')->nullable();
            $table->foreign('approved_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->text('transfer_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_details', function (Blueprint $table) {
            //
        });
    }
}
