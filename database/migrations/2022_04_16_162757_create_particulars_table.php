<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParticularsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('particulars', function (Blueprint $table) {
            $table->string('particular_id')->primary();
            $table->string('advice_note_id');
            $table->foreign('advice_note_id')->references('advice_note_id')->on('advice_notes')->onDelete('cascade');
            $table->string('particular_name');
            $table->string('particular_quantity');
            $table->string('cost_for_one_particular');
            $table->string('type_of_currency');
            $table->string('contain_vat');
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
        Schema::dropIfExists('particulars');
    }
}
