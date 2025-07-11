<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrefairSeminarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prefair_seminars', function (Blueprint $table) {
            Schema::dropIfExists('prefair_seminars');
            $table->uuid('serminarId')->primary();
            $table->string('fullName');
            $table->string('email')->nullable();
            $table->string('phoneNumber');
            $table->longText('description')->nullable();
            $table->foreignUuid('participationId')->references('participation_id')->on('exhibitors')->onDelete('CASCADE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prefair_seminars');
    }
}
