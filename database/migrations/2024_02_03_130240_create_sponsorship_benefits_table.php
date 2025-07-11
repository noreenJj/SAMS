<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSponsorshipBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *'','benefitName','','',''
     * @return void
     */
    public function up()
    {
        Schema::create('sponsorship_benefits', function (Blueprint $table) {
            $table->uuid('benefitId')->primary();
            $table->string('benefitTitle');
            $table->longText('benefitDescription')->nullable();
            $table->float('benefitCost',20,2)->default(0);
            $table->integer('benefitStatus')->default(0)->nullable();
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
        Schema::dropIfExists('sponsorship_benefits');
    }
}
