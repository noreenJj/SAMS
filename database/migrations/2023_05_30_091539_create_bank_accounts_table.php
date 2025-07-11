<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankAccountsTable extends Migration
{
    /**
     * Run the migrations.'account_id','account_number','account_name','swift_code','account_descriptions'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->uuid('account_id')->primary();
            $table->string('account_number');
            $table->string('swift_code');
            $table->string('account_currency');
            $table->string('account_name');
            $table->string('account_descriptions')->nullable();
            $table->timestamp('account_added_at')->useCurrent();
            $table->timestamp('account_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bank_accounts');
    }
}
