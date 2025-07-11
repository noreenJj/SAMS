<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropForeignFromBulkSms extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bulk_sms', function (Blueprint $table) {
            //
            $table->dropForeign(['receiver']);
            $table->dropColumn('receiver');
            $table->string('phone_number');
            $table->string('customer_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bulk_sms', function (Blueprint $table) {
            //
        });
    }
}
