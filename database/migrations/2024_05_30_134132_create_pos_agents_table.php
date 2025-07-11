<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pos_agents', function (Blueprint $table) {
            Schema::dropIfExists('pos_agents');
            $table->uuid('agentId')->primary();
            $table->string('agentName');
            $table->string('userName')->unique();
            $table->string('mobileNumber');
            $table->string('agentPassword');
            $table->string('agentToken');
            $table->foreignUuid('adminstrativeCompany')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('asignedPos')->references('posId')->on('pos_lists')->onDelete('RESTRICT');
            $table->foreignUuid('asignedLocation')->references('locationId')->on('point_of_sales')->onDelete('RESTRICT');
            $table->foreignUuid('asignedEvent')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('agentStatus')->default(1)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pos_agents');
    }
}
