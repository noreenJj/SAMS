<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulkSmsReceiversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bulk_sms_receivers', function (Blueprint $table) {
            $table->uuid('receiver_id')->primary();
            $table->string('phone_number');
            $table->string('customer_name');
            $table->string('customer_group_name');
            $table->timestamp('customer_created_at')->useCurrent(); 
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
        Schema::dropIfExists('bulk_sms_receivers');
    }
}
