<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPackageStatusToVipTicketPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vip_ticket_packages', function (Blueprint $table) {
            $table->integer('packageStatus')->default(1)->comment('0=can not be seen, 1=can be seen in APP, 2=Can be seen in other place');
            $table->integer('pStatus')->default(0)->comment('1=has plate number,0=has no plate number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vip_ticket_packages', function (Blueprint $table) {
            //
        });
    }
}
