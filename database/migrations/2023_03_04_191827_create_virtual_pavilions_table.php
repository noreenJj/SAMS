<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVirtualPavilionsTable extends Migration
{
    /**
     * Run the migrations. 'virtual_pavilion_id','pavilion_descriptions','pavilion_image_name','exhibitor_id'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('virtual_pavilions', function (Blueprint $table) {
            Schema::dropIfExists('virtual_pavilions');
            $table->uuid('virtual_pavilion_id')->primary();
            $table->string('exhibitor_id');
            $table->text('pavilion_descriptions')->nullable();
            $table->string('pavilion_image_name')->nullable();
            $table->text('welcome_word');
            $table->timestamp('pavilion_created_at')->useCurrent();
            $table->timestamp('pavilion_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('virtual_pavilions');
    }
}
