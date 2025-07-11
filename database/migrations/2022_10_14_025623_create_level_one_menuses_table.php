<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLevelOneMenusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('level_one_menuses', function (Blueprint $table) {
            Schema::dropIfExists('level_one_menuses');
            $table->uuid('level_one_menu_id')->primary();
            $table->string('level_one_common_name');
            $table->string('level_one_menu_status')->default(0);
            $table->string('level_one_icon_name')->default('icon-gear');
            $table->string('level_one_menu_link')->default('#');
            $table->string('level_one_gate_name');
            $table->timestamp('level_one_menu_created_at')->useCurrent();
            $table->timestamp('level_one_menu_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('level_one_menuses');
    }
}
