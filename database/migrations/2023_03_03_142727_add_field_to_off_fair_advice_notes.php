<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToOffFairAdviceNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('off_fair_advice_notes', function (Blueprint $table) {
            $table->text('advice_note_description')->nullable();
            $table->string('control_number')->nullable();
            $table->string('total_amount')->nullable();
            $table->string('total_vat_amount')->default(0);
            $table->string('amount_paid')->nullable();
            $table->string('balance')->nullable();
            $table->string('currency')->nullable();
            $table->string('sp_invoice_no')->nullable();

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
        });
    }
}
