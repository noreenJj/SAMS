<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpaceSizeCategoryCostsTable extends Migration
{
    /**
     * Run the migrations.
     *,
     * @return void
     */
    public function up()
    {
        Schema::create('space_size_category_costs', function (Blueprint $table) {
            Schema::dropIfExists('space_size_category_costs');
            $table->uuid('space_size_category_cost_id')->primary();
            $table->foreignUuid('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('size_range_from');
            $table->string('size_range_to');
            $table->string('size_range_cost');
            $table->timestamp('size_range_created_at')->useCurrent();
            $table->timestamp('size_range_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('space_size_category_costs');
    }
}
