<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVirtualMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('virtual_messages', function (Blueprint $table) {
            $table->uuid('message_id')->primary();
            $table->text('message');
            $table->string('message_from')->nullable();
            $table->foreignUuid('message_to')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->integer('message_status')->default(0)->nullable();
            $table->timestamp('message_sent_on')->useCurrent();
            $table->timestamp('message_read_on')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('virtual_messages');
    }
}
