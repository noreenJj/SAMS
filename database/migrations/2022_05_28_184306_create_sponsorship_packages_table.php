<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSponsorshipPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sponsorship_packages', function (Blueprint $table) {
            $table->uuid('package_id')->primary();
            $table->string('package_name');
            $table->string('package_amount')->nullable();
            $table->string('package_description')->nullable();
            $table->foreignUuid('created_by')->references('user_uuid')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('sponsorship_packages');
    }
}
