<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePavilionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pavilions', function (Blueprint $table) {
            
            
            $table->string('pavilionID')->primary();
            $table->string('userID');
            $table->foreign('userID')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->string('pavilionName');
            $table->string('TotalBooths');
            $table->string('pavilionCategory');
            $table->string('pavilionRate');
            $table->string('pavilionDescription')->nullable();
            $table->timestamp('pavilionDate')->current();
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
        Schema::dropIfExists('pavilions');
    }
}
