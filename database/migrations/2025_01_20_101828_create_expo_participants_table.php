<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpoParticipantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expo_participants', function (Blueprint $table) {
            Schema::dropIfExists('expo_participants');
            $table->uuid('participantId')->primary();
            $table->string('firstName');
            $table->string('middleName')->nullable();
            $table->string('lastName');
            $table->string('dateOfBirth');
            $table->string('sex');
            $table->string('passportNumber');
            $table->string('typeOfPassport');
            $table->string('emailAddress');
            $table->string('phoneNumber');
            $table->string('companyName');
            $table->string('companyEmail');
            $table->string('companyPhoneNumber');
            $table->longText('companyProfile');
            $table->string('typeOfParticipation');
            $table->string('programOfInterest')->nullable();
            $table->longText('anyOtherDescription')->nullable();
            $table->string('dateOfVisit');
            $table->string('companySector');
            $table->string('passportSizePhoto');
            $table->string('travelPassport');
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
        Schema::dropIfExists('expo_participants');
    }
}
