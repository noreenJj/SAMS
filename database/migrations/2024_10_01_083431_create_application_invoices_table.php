<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_invoices', function (Blueprint $table) {
            $this->down();
            $table->string('invoiceNo')->primary();
            $table->foreignUuid('customerId')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('referenceApplication')->references('applicationId')->on('e_permit_applications')->onDelete('RESTRICT');
            $table->string('spInvoiceNo')->nullable()->unique();
            $table->string('controlNumber')->nullable();
            $table->float('invoiceAmount',20,2)->default(0);
            $table->float('amountPaid',20,2)->default(0)->nullable();
            $table->string('currency');
            $table->float('vatAmount',20,2)->default(0)->nullable();
            $table->longText('invoiceDescription')->nullable();
            $table->string('expireDate')->nullable();
            $table->integer('paymentMode')->default(1)->comment('1= Full,2=Partial,3= Exactly');
            $table->integer('invoiceStatus')->default(1)->nullable()->comment('1=Active,2=Expired,0=Canceled');
            $table->string('newExpireDate')->nullable();
            $table->foreignUuid('createdBy')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->timestamp('invoiceDate')->useCurrent();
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
        Schema::dropIfExists('application_invoices');
    }
}
