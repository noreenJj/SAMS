<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVirtualServicesTable extends Migration
{
    /**
     * Run the migrations. 'virtual_service_id','virtual_pavilion_id','service_descriptions','service_image_name','service_title'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('virtual_services', function (Blueprint $table) {
            Schema::dropIfExists('virtual_services');
            $table->uuid('virtual_service_id')->primary();
            $table->foreignUuid('participation_id')->references('participation_id')->on('exhibitors')->onDelete('RESTRICT');
            $table->string('service_name')->nullable();
            $table->text('service_descriptions')->nullable();
            $table->string('service_image_name')->nullable();
            $table->timestamp('service_created_at')->useCurrent();
            $table->timestamp('service_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('virtual_services');
    }
}
