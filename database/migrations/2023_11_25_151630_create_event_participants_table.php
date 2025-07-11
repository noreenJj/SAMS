<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventParticipantsTable extends Migration
{
    /**
     * Run the migrations.'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_participants', function (Blueprint $table) {
            Schema::dropIfExists('event_participants');
            $table->string('participantId')->primary();
            $table->string('participantName');
            $table->string('participantTitle')->nullable();
            $table->string('participantEmail')->nullable();
            $table->string('participantPhone')->nullable();
            $table->string('eventNumber')->nullable();
            $table->string('participantWebsite')->nullable();
            $table->longText('participantProfile')->nullable();
            $table->string('participantCompany')->nullable();
            $table->longText('companyProfile')->nullable();
            $table->string('participantPhoto')->nullable();
            $table->string('companyLogo')->nullable();
            $table->integer('participantStatus')->default(0)->nullable();
            $table->timestamp('registeredAt')->useCurrent();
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
        Schema::dropIfExists('event_participants');
    }
}
