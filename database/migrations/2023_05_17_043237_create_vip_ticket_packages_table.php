<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVipTicketPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vip_ticket_packages', function (Blueprint $table) {
            Schema::dropIfExists('vip_ticket_packages');
            $table->uuid('vip_package_id')->primary();
            $table->string('package_name');
            $table->string('package_color');
            $table->text('package_discriptions')->nullable();
            $table->double('package_cost',20,2);
            $table->string('currency');
            $table->string('gfs_code');
            $table->timestamp('package_created_at')->useCurrent();
            $table->timestamp('package_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vip_ticket_packages');
    }
}
