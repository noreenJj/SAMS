<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExchangeRatesTable extends Migration
{
    /**
     * Run the migrations.
     *'','','','',
     * @return void
     */
    public function up()
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->uuid('currencyId')->primary();
            $table->string('currencyCode')->unique();
            $table->float('BUYING',20,2)->default(0)->nullable();
            $table->float('SELLING',20,2)->default(0)->nullable();
            $table->float('MEAN',20,2)->default(0)->nullable();
            $table->timestamp('createdAt')->useCurrent();
            $table->timestamp('lastUpdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exchange_rates');
    }
}
