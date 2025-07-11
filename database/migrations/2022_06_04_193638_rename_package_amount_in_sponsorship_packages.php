<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenamePackageAmountInSponsorshipPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sponsorship_packages', function (Blueprint $table) {
            //
            // $table->renameColumn('package_amount','from_amount');
            $table->string('from_amount');
            $table->string('to_amount');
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
            // $table->renameColumn('package_amount','from_amount');
            $table->dropIfExists('to_amount');
            $table->dropIfExists('from_amount');
        });
    }
}
