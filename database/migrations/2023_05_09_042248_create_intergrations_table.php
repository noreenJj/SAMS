<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIntergrationsTable extends Migration
{
    /**
     * Run the migrations. 'intergration_id','post_customer','post_invoice','billing_service_code','access_token'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('intergrations', function (Blueprint $table) {
            Schema::dropIfExists('intergrations');
            $table->uuid('intergration_id')->primary();
            $table->string('billing_base_url')->nullable();
            $table->string('billing_service_code')->nullable();
            $table->string('billing_access_token')->nullable();
            $table->foreignUuid('intergration_created_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->timestamp('intergration_created_at')->useCurrent();
            $table->timestamp('intergration_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('intergrations');
    }
}
