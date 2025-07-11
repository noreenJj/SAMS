<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadgesAllocationsTable extends Migration
{
    /**
     * Run the migrations. 'badge_allocation_id','company_id','badges_allocated','event_id','badges_used'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badges_allocations', function (Blueprint $table) {
            $table->uuid('badge_allocation_id')->primary();
            $table->foreignUuid('company_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('event_id')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('badges_allocated')->default(0);
            $table->integer('badges_used')->default(0);
            $table->timestamp('allocation_created_at')->useCurrent();
            $table->timestamp('allocation_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('badges_allocations');
    }
}
