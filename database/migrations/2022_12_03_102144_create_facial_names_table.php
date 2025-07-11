<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacialNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('facial_names', function (Blueprint $table) {
            Schema::dropIfExists('facial_names');
            $table->uuid('company_id')->primary();
            $table->string('company_name');
            $table->string('group_id')->nullable();
            $table->timestamp('ficial_name_created_at')->useCurrent();
            $table->timestamp('facial_name_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('facial_names');
    }
}
