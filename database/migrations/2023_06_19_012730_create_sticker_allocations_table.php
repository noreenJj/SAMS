<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStickerAllocationsTable extends Migration
{
    /**
     * Run the migrations.'','sticker_id','company_id','event_id','provided_stickers','provided_by','reasons','attachment',
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sticker_allocations', function (Blueprint $table) {
            Schema::dropIfExists('sticker_allocations');
            $table->uuid('allocation_id')->primary();
            $table->foreignUuid('sticker_id')->references('serviceID')->on('additional_services')->onDelete('RESTRICT');
            $table->foreignUuid('company_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('event_id')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('provided_stickers')->default(0)->nullable();
            $table->foreignUuid('provided_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->text('reasons');
            $table->string('attachment')->nullable();
            $table->timestamp('sticker_allocated_on')->useCurrent();
            $table->timestamp('sticker_allocation_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sticker_allocations');
    }
}
