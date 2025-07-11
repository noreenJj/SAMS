<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssociateCompanyToCompanyMembers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_members', function (Blueprint $table) {
            $table->string('associateCompany')->nullable();
            $table->foreign('associateCompany')->references('companyID')->on('companies')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_members', function (Blueprint $table) {
            //
        });
    }
}
