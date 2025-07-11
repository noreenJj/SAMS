<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssociateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('associate_companies', function (Blueprint $table) {
            $table->uuid('ass_company_id')->primary();
            $table->foreignUuid('company_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->string('company_name');
            $table->string('company_phone');
            $table->string('company_email')->nullable();
            $table->timestamp('company_registered_at')->useCurrent();
            $table->timestamp('company_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('associate_companies');
    }
}
