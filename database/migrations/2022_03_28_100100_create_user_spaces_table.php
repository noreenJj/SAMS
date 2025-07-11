<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserSpacesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_spaces', function (Blueprint $table) {
            $table->string('userSpaceID')->primary();
            $table->string('assignedTo');
            $table->string('assignedBy');
            $table->string('pavilionID');
            $table->string('otherSpaceID');
            $table->foreign('assignedTo')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->foreign('assignedBy')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->foreign('pavilionID')->references('pavilionID')->on('pavilions')->onDelete('cascade');
            $table->foreign('otherSpaceID')->references('spaceID')->on('other_spaces')->onDelete('cascade');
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
        Schema::dropIfExists('user_spaces');
    }
}
