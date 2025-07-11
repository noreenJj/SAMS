<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApiRequestsTable extends Migration
{
    /**
     * Run the migrations. 'client_id','access_token','base_url'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_requests', function (Blueprint $table) {
            Schema::dropIfExists('api_requests');
            $table->uuid('client_id')->primary();
            $table->string('request_name')->unique();
            $table->string('access_token')->unique();
            $table->string('client_email');
            $table->timestamp('request_created_at')->useCurrent();
            $table->timestamp('request_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('api_requests');
    }
}
