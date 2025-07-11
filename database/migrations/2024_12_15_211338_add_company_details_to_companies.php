<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyDetailsToCompanies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('registrationNo')->nullable();
            $table->string('originality')->nullable();
            $table->string('tinNo')->nullable();
            $table->string('companyTel')->nullable();
            $table->string('companyAddress')->nullable();
            $table->string('website')->nullable();
            $table->string('personalName')->nullable();
            $table->string('personalEmail')->nullable();
            $table->string('personalPhone')->nullable();
            $table->string('personalTitle')->nullable();
            $table->string('tinStatus')->default('UNVERIFIED')->nullable();
            $table->string('brnStatus')->default('UNVERIFIED')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            //
        });
    }
}
