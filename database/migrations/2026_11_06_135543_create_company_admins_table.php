<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('company_admins')) {
            Schema::create('company_admins', function (Blueprint $table) {
                $table->uuid('referenceId')->primary();
                $table->uuid('companyId')->index();
                $table->uuid('adminId')->index();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('company_admins');
    }
};