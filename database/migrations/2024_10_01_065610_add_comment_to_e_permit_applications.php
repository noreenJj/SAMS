<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommentToEPermitApplications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('e_permit_applications', function (Blueprint $table) {
            $table->integer('typeOfApplication')->nullable()->comment('1=Local,2=International');
            $table->string('lastComment')->nullable();
            $table->foreign('lastComment')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->longText('reviewComment')->nullable();
            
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
