<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffFairSpaceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('off_fair_space_categories', function (Blueprint $table) {
            $table->uuid('space_category_id');
            $table->string('category_name');
            $table->foreignUuid('category_created_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->timestamp('category_created_at')->useCurrent();
            $table->timestamp('category_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('off_fair_space_categories');
    }
}
