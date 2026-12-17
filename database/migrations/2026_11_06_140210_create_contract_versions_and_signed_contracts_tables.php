<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('contract_versions')) {
            Schema::create('contract_versions', function (Blueprint $table) {
                $table->uuid('version_id')->primary();
                $table->string('exhibition_year')->nullable();
                $table->string('document_type'); // RULES, CONTRACT, TERMS
                $table->string('version_number');
                $table->text('content')->nullable();
                $table->string('file_path')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('effective_from')->useCurrent();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('signed_contracts')) {
            Schema::create('signed_contracts', function (Blueprint $table) {
                $table->uuid('signature_id')->primary();
                $table->uuid('version_id')->index();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('ip_address')->nullable();
                $table->timestamp('accepted_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('signed_contracts');
        Schema::dropIfExists('contract_versions');
    }
};