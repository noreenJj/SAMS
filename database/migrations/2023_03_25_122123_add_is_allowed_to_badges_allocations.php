<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsAllowedToBadgesAllocations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('badges_allocations', function (Blueprint $table) {
            $table->integer('is_allowed')->default(0)->nullable();
            $table->string('provission_attachment')->nullable();
            $table->text('descriptions')->nullable();
            $table->string('allowed_by')->nullable();
            $table->foreign('allowed_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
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
