<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCostToSponsorshipPackageContents extends Migration
{
    /**
     * Run the migrations.'',''
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sponsorship_package_contents', function (Blueprint $table) {
            $table->longText('content_description')->nullable();
            $table->float('contentCost',20,2)->nullable();
            $table->string('eventId')->nullable();
            $table->foreign('eventId')->references('event_id')->on('events')->onDelete('RESTRICT');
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
