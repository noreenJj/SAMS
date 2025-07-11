<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTicketAmountToProducedTickets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('produced_tickets', function (Blueprint $table) {

            $table->dropForeign(['packageId']);
            $table->dropColumn('packageId');
            $table->dropColumn('requestNo');
            $table->float('ticketAmount',20,2)->nullable();
            $table->string('customerName')->nullable();
            $table->string('ticketName')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('produced_tickets', function (Blueprint $table) {
            //
        });
    }
}
