<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBoothsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booths', function (Blueprint $table) {
            $table->string('boothID')->primary();
            $table->string('pavilionID');
            $table->foreign('pavilionID')->references('pavilionID')->on('pavilions')->onDelete('cascade');
            $table->string('boothNo');
            $table->string('boothSize');
            $table->string('boothLocation');
            $table->string('boothCost');
            $table->timestamp('boothDate')->current();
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
        Schema::dropIfExists('booths');
    }
}
