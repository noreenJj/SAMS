<?php

use Facade\Ignition\Tabs\Tab;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOnlineTicketsTable extends Migration
{
    /**
     * Run the migrations.
     * '','packageId','','','','requestNo',''
     *
     * @return void
     */
    public function up()
    {
        Schema::create('online_tickets', function (Blueprint $table) {
            Schema::dropIfExists('online_tickets');
            $table->uuid('requestId')->primary();
            $table->foreignUuid('packageId')->references('vip_package_id')->on('vip_ticket_packages')->onDelete('RESTRICT');
            $table->string('requestedBy')->nullable();
            $table->string('email')->nullable();
            $table->string('phoneNumber')->nullable();
            $table->string('requestNo')->nullable();
            $table->integer('quantity');
            $table->string('plateNumber')->nullable();
            $table->foreignUuid('event')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('requestStatus')->default(1)->nullable();
            $table->string('ticketNo')->unique()->nullable();
            $table->timestamp('requestedAt')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('online_tickets');
    }
}
