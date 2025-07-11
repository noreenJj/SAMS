<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairUtilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_utilities', function (Blueprint $table) {
            $table->uuid('utility_id')->primary();
            $table->string('utility_name');
            $table->bigInteger('utility_cost');
            $table->string('utility_priolity');
            $table->foreignUuid('utility_created_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->longText('utility_description');
            $table->timestamp('utility_created_at')->current();
            $table->timestamp('utility_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_utilities');
    }
}
