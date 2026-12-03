<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('contract_signatures')) {
            Schema::create('contract_signatures', function (Blueprint $table) {
                $table->uuid('signature_id')->primary();
                $table->uuid('version_id')->index();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('ip_address')->nullable();
                $table->timestamp('accepted_at')->useCurrent();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('contract_signatures');
    }
};