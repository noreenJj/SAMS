<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountsToAdviceNotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('advice_notes', function (Blueprint $table) {
            $table->integer('discount')->default(0)->nullable();
            $table->text('discount_reasons')->nullable();
            $table->string('discount_attachment')->nullable();
            $table->string('initially_assessed_by')->nullable();
            $table->foreign('initially_assessed_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('finally_assessed_by')->nullable();
            $table->foreign('finally_assessed_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('rejection_reasons')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advice_notes', function (Blueprint $table) {
            //
        });
    }
}
