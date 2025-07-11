<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerToOffFairAdviceNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_advice_notes', function (Blueprint $table) {
            //
            $table->foreignUuid('customer')->references('customer_id')->on('off_fair_customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('off_fair_advice_notes', function (Blueprint $table) {
            //
            $table->dropIfExists('customer');
        });
    }
}
