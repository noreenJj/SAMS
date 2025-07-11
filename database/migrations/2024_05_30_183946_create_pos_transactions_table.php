<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosTransactionsTable extends Migration
{
    /**
     * Run the migrations.'','ticketAmount','ticketName','printedBy','locationId','posUsed','eventId'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pos_transactions', function (Blueprint $table) {
            Schema::dropIfExists('pos_transactions');
            $table->uuid('ticketId')->primary();
            $table->string('ticketNo')->unique();
            $table->float('ticketAmount',20,2);
            $table->integer('ticketStatus')->default(1);
            $table->integer('scanStatus')->default(0)->nullable();
            $table->foreignUuid('serviceId')->references('vip_package_id')->on('vip_ticket_packages')->onDelete('RESTRICT');
            $table->foreignUuid('printedBy')->references('agentId')->on('pos_agents')->onDelete('RESTRICT');
            $table->foreignUuid('locationId')->references('locationId')->on('point_of_sales')->onDelete('RESTRICT');
            $table->foreignUuid('posUsed')->references('posId')->on('pos_lists')->onDelete('RESTRICT');
            $table->foreignUuid('eventId')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->string('updatedBy')->nullable();
            $table->foreign('updatedBy')->references('agentId')->on('pos_agents')->onDelete('RESTRICT');
            $table->longText('ticketDescription')->nullable();
            $table->timestamp('ticketDate')->useCurrent();
            $table->timestamp('ticketUpdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pos_transactions');
    }
}
