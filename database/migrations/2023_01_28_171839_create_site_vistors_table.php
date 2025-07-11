<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteVistorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_vistors', function (Blueprint $table) {
            Schema::dropIfExists('site_vistors');
            $table->uuid('vistor_id')->primary();
            $table->ipAddress('vistor_ip_address');
            $table->string('page_visted');
            $table->timestamp('visted_on')->useCurrent();
            $table->timestamp('last_refresh')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('site_vistors');
    }
}
