<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSponsorshipPackageContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sponsorship_package_contents', function (Blueprint $table) {
            $table->uuid('package_content_id')->primary();
            $table->foreignUuid('package_id')->references('package_id')->on('sponsorship_packages')->onDelete('cascade');
            $table->string('content_name');
            $table->string('content_description')->nullable();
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
        Schema::dropIfExists('sponsorship_package_contents');
    }
}
