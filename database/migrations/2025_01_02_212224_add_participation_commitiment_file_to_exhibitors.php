<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParticipationCommitimentFileToExhibitors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exhibitors', function (Blueprint $table) {
            $table->string('participationCommitimentFile')->nullable();
            $table->string('fileIsEditable')->nullable();
            $table->longText('exhibitedProducts')->nullable();
            $table->string('makeSales')->default('No')->nullable();
            $table->longText('exhibitionSpace')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exhibitors', function (Blueprint $table) {
            //
        });
    }
}
