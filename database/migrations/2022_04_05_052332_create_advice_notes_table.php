<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdviceNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advice_notes', function (Blueprint $table) {
            $table->string('advice_note_id')->primary();
            $table->string('user_id');
            $table->string('company_id');
            $table->string('exhibition_year');
            $table->string('bill_generated');
            $table->timestamp('created_at')->current();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable();
            $table->foreign('user_id')->references('user_uuid')->on('users')->onDelete('cascade');
            $table->foreign('company_id')->references('companyID')->on('companies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advice_notes');
    }
}
