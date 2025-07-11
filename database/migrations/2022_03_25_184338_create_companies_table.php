<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->string('companyID')->primary();
            $table->string('userID');
            $table->foreign('userID')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('companyName');
            $table->string('companyEmail')->nullable();
            $table->string('companyPhone')->nullable();
            $table->string('companyCategory')->nullable();
            $table->string('companyLocation')->nullable();
            $table->string('password');
            $table->timestamp('registrationDate')->current();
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
        Schema::dropIfExists('companies');
    }
}
