<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNationalBrandCompetitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('national_brand_competitions', function (Blueprint $table) {
            Schema::dropIfExists('national_brand_competitions');
            $table->string('competitionNumber')->primary();
            $table->string('fullName');
            $table->string('phoneNumber');
            $table->string('zippedFile');
            $table->longText('logoDescription');
            $table->integer('status')->default(1);
            $table->string('emailAddress');
            $table->timestamp('submitedAt')->useCurrent();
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
        Schema::dropIfExists('national_brand_competitions');
    }
}
