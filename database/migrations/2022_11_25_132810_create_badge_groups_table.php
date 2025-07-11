<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadgeGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badge_groups', function (Blueprint $table) {
            Schema::dropIfExists('badge_groups');
            $table->uuid('group_id')->primary();
            $table->string('group_name');
            $table->string('text_color');
            $table->string('group_background_color');
            $table->timestamp('group_created_at')->useCurrent();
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
        Schema::dropIfExists('badge_groups');
    }
}
