<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCountryToExpoParticipants extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expo_participants', function (Blueprint $table) {
            $table->string('country')->default('Tanzania')->nullable();
            $table->string('participantStatus')->default('UNAPPROVED')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expo_participants', function (Blueprint $table) {
            //
        });
    }
}
