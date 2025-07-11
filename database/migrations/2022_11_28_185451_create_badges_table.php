<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('badges', function (Blueprint $table) {
            Schema::dropIfExists('badges');
            $table->string('badge_id')->primary();
            $table->foreignUuid('organization_id')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('member_id')->references('member_id')->on('company_members')->onDelete('RESTRICT');
            $table->string('badge_status')->default(0);
            $table->foreignUuid('event_id')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->timestamp('badge_generated_at')->useCurrent();
            $table->timestamp('badge_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('badges');
    }
}
