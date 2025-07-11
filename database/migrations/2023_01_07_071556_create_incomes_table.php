<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *'income_id','gfs_code','income_name', 'description'
     * @return void
     */
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            Schema::dropIfExists('incomes');
            $table->string('gfs_code')->primary();
            $table->string('income_name');
            $table->string('description')->nullable();
            $table->timestamp('income_created_at')->useCurrent();
            $table->timestamp('income_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('incomes');
    }
}
