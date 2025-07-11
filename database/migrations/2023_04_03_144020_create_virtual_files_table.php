<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVirtualFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('virtual_files', function (Blueprint $table) {
            $table->uuid('image_id')->primary();
            $table->string('reference_id');
            $table->integer('destination');
            $table->timestamp('image_added_at')->useCurrent();
            $table->timestamp('image_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('virtual_files');
    }
}
