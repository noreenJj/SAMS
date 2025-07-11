<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_customers', function (Blueprint $table) {
           $table->uuid('customer_id')->primary();
           $table->string('customer_name');
           $table->string('customer_phone');
           $table->string('customer_email')->nullable();
           $table->string('customer_home_location');
           $table->foreignUuid('customer_registered_by')->references('user_uuid')->on('users')->onDelete('cascade');
           $table->timestamp('customer_registered_at')->current();
           $table->timestamp('customer_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_customers');
    }
}
