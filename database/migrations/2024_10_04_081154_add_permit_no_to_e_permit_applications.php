<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPermitNoToEPermitApplications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('e_permit_applications', function (Blueprint $table) {
            $table->string('permitNo')->nullable();
            $table->string('authorizedBy')->nullable();
            $table->foreign('authorizedBy')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('DateOfIssue')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('e_permit_applications', function (Blueprint $table) {
            //
        });
    }
}
