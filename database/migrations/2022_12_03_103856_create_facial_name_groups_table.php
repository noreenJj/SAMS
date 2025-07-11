<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacialNameGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('facial_name_groups', function (Blueprint $table) {
            Schema::dropIfExists('facial_name_groups');
            $table->uuid('group_id')->primary();
            $table->string('group_name');
            $table->string('background_color');
            $table->string('text_color');
            $table->timestamp('group_created_at')->useCurrent()->useCurrent();
            $table->timestamp('group_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('facial_name_groups');
    }
}
