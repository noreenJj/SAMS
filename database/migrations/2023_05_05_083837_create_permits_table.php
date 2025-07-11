<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permits', function (Blueprint $table) {
            Schema::dropIfExists('permits');
            $table->uuid('permit_id')->primary();
            $table->foreignUuid('company_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('event_id')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('permitStatus')->default(1);
            $table->integer('leveTwoStatus')->nullable();
            $table->longText('leveTwoDescription')->nullable();
            $table->integer('leveThreeStatus')->nullable();
            $table->longText('leveThreeDescription')->nullable();
            $table->integer('leveFourStatus')->nullable();
            $table->longText('leveFourDescription')->nullable();
            $table->integer('permit_type')->nullable();
          $table->foreignUuid('created_by')->references('user_uuid')->on('users')->onDelete('restrict');
            $table->timestamp('permit_created_at')->useCurrent();
            $table->timestamp('permit_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permits');
    }
}
