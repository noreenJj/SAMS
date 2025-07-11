<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairSpacesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::create('off_fair_spaces', function (Blueprint $table) {
            Schema::dropIfExists('off_fair_space_bookings');
            Schema::dropIfExists('off_fair_advice_notes');
            Schema::dropIfExists('off_fair_spaces');
            $table->uuid('space_id')->primary();
            $table->string('space_registered_by');
            $table->foreign('space_registered_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('space_cost')->nullable();
            $table->string('average_population')->nullable();
            $table->string('space_name');
            $table->string('space_size');
            $table->longText('space_descriptions')->nullable();
            $table->timestamp('space_created_at')->useCurrent();
            $table->timestamp('space_updated_at')->useCurrentOnUpdate()->nullable();

        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */

    public function down()
    {
        Schema::dropIfExists('off_fair_spaces');
    }
}
