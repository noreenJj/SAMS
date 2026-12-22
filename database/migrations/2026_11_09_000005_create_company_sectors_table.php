<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('company_sectors')) {
            return;
        }

        Schema::create('company_sectors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('companyID')->nullable();
            $table->string('sectorID')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_sectors');
    }
};