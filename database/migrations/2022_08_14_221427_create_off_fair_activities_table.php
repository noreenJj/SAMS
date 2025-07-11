<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_activities', function (Blueprint $table) {
            $table->uuid('activity_id')->primary();
            $table->foreignUuid('activity_created_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('activity_name');
            $table->longText('activity_descriptions')->nullable();
            $table->string('activity_cost')->nullable();
            $table->timestamp('activity_created_at')->useCurrent();
            $table->timestamp('activity_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_activities');
    }
}
