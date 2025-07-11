<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBlockedByToCompanyMembers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_members', function (Blueprint $table) {
            $table->string('blocked_by')->nullable();
            $table->string('unblocked_by')->nullable();
            $table->foreign('blocked_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->foreign('unblocked_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_members', function (Blueprint $table) {
            //
        });
    }
}
