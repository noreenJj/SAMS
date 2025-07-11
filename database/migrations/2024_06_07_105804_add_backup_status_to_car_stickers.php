<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBackupStatusToCarStickers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('car_stickers', function (Blueprint $table) {
            $table->integer('backupStatus')->default(0)->nullable();
            $table->integer('deleteStatus')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('car_stickers', function (Blueprint $table) {
            //
        });
    }
}
