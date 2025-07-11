<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_details', function (Blueprint $table) {
            $table->string('companyDetailID')->primary();
            $table->string('companyID');
            $table->foreign('companyID')->references('companyID')->on('companies')->onDelete('cascade');
            $table->string('userID');
            $table->foreign('userID')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('registrationNo')->nullable();
            $table->string('originality')->nullable();
            $table->string('tinNo')->nullable();
            $table->string('companyTel')->nullable();
            $table->string('companyAddress')->nullable();
            $table->string('website')->nullable();
            $table->string('personalName')->nullable();
            $table->string('personalEmail')->nullable();
            $table->string('personalPhone')->nullable();
            $table->timestamp('detailDate')->current();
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
        Schema::dropIfExists('company_details');
    }
}
