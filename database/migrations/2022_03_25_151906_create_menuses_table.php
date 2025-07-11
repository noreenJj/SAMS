<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menuses', function (Blueprint $table) {
            $table->string('menu_id')->primary();
            $table->string('user_id');
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('resource_name');
            $table->string('gate_name');
            $table->string('common_name');
            $table->string('status');
            
            $table->timestamp('menu_date')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menuses');
    }
}
