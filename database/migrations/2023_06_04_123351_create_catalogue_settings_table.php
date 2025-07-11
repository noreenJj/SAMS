<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatalogueSettingsTable extends Migration
{
    /**
     * Run the migrations.'leader_id','leader_name','leader_title','leader_image','appriciation_word','order_number'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catalogue_settings', function (Blueprint $table) {
            Schema::dropIfExists('catalogue_settings');
            $table->uuid('leader_id')->primary();
            $table->string('leader_name');
            $table->string('leader_image');
            $table->string('leader_title');
            $table->text('appriciation_word');
            $table->integer('order_number');
            $table->foreignUuid('event')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->timestamp('leader_created_at')->useCurrent();
            $table->timestamp('leader_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('catalogue_settings');
    }
}
