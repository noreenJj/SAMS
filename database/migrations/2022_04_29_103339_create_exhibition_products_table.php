<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExhibitionProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exhibition_products', function (Blueprint $table) {
            $table->string('exhibition_product_id')->primary();
            $table->string('user_id');
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('exhibitor_id');
            $table->foreign('exhibitor_id')->references('companyID')->on('companies')->onDelete('cascade');
            $table->string('exhibition_year');
            $table->string('product_list');
            $table->timestamp('created_at')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exhibition_products');
    }
}
