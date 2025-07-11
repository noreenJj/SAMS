<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmergenceBadgesTable extends Migration
{
    /**
     * Run the migrations.'','','',
        
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emergence_badges', function (Blueprint $table) {
            $table->uuid('companyId')->primary();
            $table->string('companyName');
            $table->string('companyEmail')->nullable();
            $table->string('companyPhone')->nullable();
            $table->string('eventCode');
            $table->string('badgeTitle');
            $table->timestamp('createdAt')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emergence_badges');
    }
}
