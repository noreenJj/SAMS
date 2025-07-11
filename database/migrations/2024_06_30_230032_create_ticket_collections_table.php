<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ticket_collections', function (Blueprint $table) {
            Schema::dropIfExists('ticket_collections');
            $table->uuid('collectionId')->primary();
            $table->foreignUuid('customerId')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->float('amountExpected',20,2)->nullable();
            $table->float('amountCollected',20,2)->nullable();
            $table->float('differenceAmount',20,2)->nullable();
            $table->string('paymentDate')->nullable();
            $table->string('controlNumber')->nullable();
            $table->string('sp_invoice_no')->nullable();
            $table->string('paymentReceipt')->nullable();
            $table->float('amountPaid',20,2)->default(0)->nullable();
            $table->integer('collectionStatus')->default(0)->nullable();
            $table->timestamp('collectionDate')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ticket_collections');
    }
}
