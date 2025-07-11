<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_packages', function (Blueprint $table) {
            $table->uuid('customer_package_id');
            $table->foreignUuid('customer_id')->references('companyID')->on('companies')->onDelete('cascade');
            $table->string('package_name');
            $table->string('package_description')->nullable();
            $table->string('package_amount')->nullable();
            $table->string('exhibition_year');
            $table->foreignUuid('created_by')->references('user_uuid')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('customer_packages');
    }
}
