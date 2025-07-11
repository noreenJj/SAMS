<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceChargesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_charges', function (Blueprint $table) {
            $table->string('service_charge_id')->primary();
            $table->string('company_id');
            $table->string('user_id');
            $table->string('exhibition_year');
            $table->string('advice_note_generated');
            $table->foreign('company_id')->references('companyID')->on('companies')->onDelete('cascade');
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('service_quantity');
            $table->timestamp('created_at')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_charges');
    }
}
