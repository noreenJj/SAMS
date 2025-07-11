<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLevelTwoMenusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('level_two_menuses', function (Blueprint $table) {
            Schema::dropIfExists('level_two_menuses');
            $table->uuid('level_two_menu_id')->primary();
            $table->string('level_two_common_name');
            $table->string('level_two_menu_status')->default(0);
            $table->string('level_two_icon_name')->default('icon-gear');
            $table->string('level_two_menu_link')->default('#');
            $table->string('level_two_gate_name');
            $table->foreignUuid('upper_level_id')->references('level_one_menu_id')->on('level_one_menuses')->onDelete('RESTRICT');
            $table->timestamp('level_two_menu_created_at')->useCurrent();
            $table->timestamp('level_two_menu_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('level_two_menuses');
    }
}
