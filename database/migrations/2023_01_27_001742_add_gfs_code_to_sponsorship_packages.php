<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGfsCodeToSponsorshipPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sponsorship_packages', function (Blueprint $table) {
           $table->dropForeign(['created_by']);
           $table->dropColumn('created_by');
           $table->string('gfs_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sponsorship_packages', function (Blueprint $table) {
            //
        });
    }
}
