<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBenefitToSponsorshipPackageContents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sponsorship_package_contents', function (Blueprint $table) {
            $table->dropColumn(['content_name','content_description']);
            $table->string('benefitId')->nullable();
            $table->foreign('benefitId')->references('benefitId')->on('sponsorship_benefits')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sponsorship_package_contents', function (Blueprint $table) {
            //
        });
    }
}
