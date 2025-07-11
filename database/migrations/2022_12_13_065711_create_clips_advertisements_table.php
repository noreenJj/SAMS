<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClipsAdvertisementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clips_advertisements', function (Blueprint $table) {
            Schema::dropIfExists('clips_advertisements');
            $table->uuid('advertisement_id')->primary();
            $table->string('advertisement_title');
            $table->string('advertisement_descriptions')->nullable();
            $table->string('clip')->nullable();
            $table->string('advertising_days');
            $table->string('status');
            $table->timestamp('advertisement_created_at')->useCurrent();
            $table->timestamp('advertisement_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clips_advertisements');
    }
}
