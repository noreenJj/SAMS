<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('rules_acceptances')) {
            return;
        }

        Schema::create('rules_acceptances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('userID');
            $table->string('version_number');
            $table->string('ip_address')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rules_acceptances');
    }
};