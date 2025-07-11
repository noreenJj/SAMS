<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulkSmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bulk_sms', function (Blueprint $table) {
            Schema::dropIfExists('bulk_sms');
            $table->uuid('sms_id')->primary();
            $table->foreignUuid('receiver')->references('receiver_id')->on('bulk_sms_receivers')->onDelete('cascade');
            $table->longText('sms_body');
            $table->string('sms_status')->default(0);
            $table->string('sms_sent_on');
            $table->timestamp('sms_created_at')->useCurrent();
            $table->timestamp('sms_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bulk_sms');
    }
}
