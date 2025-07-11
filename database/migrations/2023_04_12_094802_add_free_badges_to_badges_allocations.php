<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFreeBadgesToBadgesAllocations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('badges_allocations', function (Blueprint $table) {
            $table->integer('free_badges')->default(0)->nullable();
            $table->text('reasons')->nullable();
            $table->string('attachment')->nullable();
            $table->string('free_badge_added_by')->nullable();
            $table->foreign('free_badge_added_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('badges_allocations', function (Blueprint $table) {
            //
        });
    }
}
