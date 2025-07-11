<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExhibitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exhibitors', function (Blueprint $table) {
            $table->string('participation_id')->primary();
            $table->string('exhibitor_id');
            $table->foreign('exhibitor_id')->references('companyID')->on('companies')->onDelete('cascade');
            $table->string('exhibition_year');
            $table->string('served_by');
            $table->foreign('served_by')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->timestamp('served_at')->current();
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
        Schema::dropIfExists('exhibitors');
    }
}
