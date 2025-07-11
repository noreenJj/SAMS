<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarStickersTable extends Migration
{
    /**
     * Run the migrations.'sticker_id','sticker_title','company_id','event_id','printed_by'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('car_stickers', function (Blueprint $table) {
            Schema::dropIfExists('car_stickers');
            $table->uuid('sticker_id')->primary();
            $table->foreignUuid('company_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('design_group')->references('group_id')->on('badge_groups')->onDelete('RESTRICT');
            $table->string('plate_number');
            $table->string('imegency_plate_number')->nullable();
            $table->foreignUuid('event_id')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('sticker_status')->default(0)->nullable();
            $table->foreignUuid('printed_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->foreignUuid('reference_sticker')->references('serviceID')->on('additional_services')->onDelete('RESTRICT');
            $table->timestamp('printed_at')->useCurrent();
            $table->timestamp('reprinted_at')->useCurrentOnUpdate()->nullable();
            $table->string('reprented_by')->nullable();
            $table->foreign('reprented_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('car_stickers');
    }
}
