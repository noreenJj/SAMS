<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->string('companyID')->primary();
                $table->string('registrationID')->unique();
                $table->string('companyName');
                $table->string('companyEmail')->nullable();
                $table->string('companyPhone')->nullable();
                $table->string('companyCategory')->nullable();
                $table->string('companyLocation')->nullable();
                $table->string('region')->nullable();
                $table->timestamp('registrationDate')->useCurrent();
                $table->timestamp('updated_at')->nullable();
                $table->string('companySector')->nullable()->index();
                $table->integer('status');
                $table->string('sp_customer_no')->nullable()->unique();
                $table->string('associate_company')->nullable();
                $table->integer('isAcceptedTerms')->default(0);
                $table->string('companyLogo')->nullable();
                $table->integer('referenceModule')->nullable();
                $table->string('registrationNo')->nullable();
                $table->enum('originality', ['DOMESTIC', 'FOREIGN', 'JOINT_VENTURE'])->nullable();
                $table->string('tinNo')->nullable();
                $table->string('companyTel')->nullable();
                $table->string('companyAddress')->nullable();
                $table->string('website')->nullable();
                $table->string('personalName')->nullable();
                $table->string('personalEmail')->nullable();
                $table->string('personalPhone')->nullable();
                $table->string('personalTitle')->nullable();
                $table->string('tinStatus')->default('UNVERIFIED');
                $table->string('brnStatus')->default('UNVERIFIED');
                $table->string('lastUpdatedOn')->default('2025');
                $table->boolean('hasOtherCompanies')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
};