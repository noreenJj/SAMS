<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('certificate_templates')) {
            Schema::create('certificate_templates', function (Blueprint $table) {
                $table->uuid('template_id')->primary();
                $table->string('exhibition_year')->nullable();
                $table->string('certificate_type'); // PARTICIPATION, WINNER
                $table->string('template_name');
                $table->string('template_path');
                $table->boolean('is_active')->default(true);
                $table->uuid('created_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('issued_certificates')) {
            Schema::create('issued_certificates', function (Blueprint $table) {
                $table->uuid('certificate_id')->primary();
                $table->uuid('template_id')->index();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('exhibition_year')->nullable();
                $table->string('certificate_type');
                $table->string('certificate_number')->unique();
                $table->string('verification_code')->nullable()->unique();
                $table->string('file_path')->nullable();
                $table->string('status')->default('PENDING'); // PENDING, ISSUED, REVOKED
                $table->timestamp('issued_at')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('awards')) {
            Schema::create('awards', function (Blueprint $table) {
                $table->uuid('award_id')->primary();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('exhibition_year')->nullable();
                $table->string('award_name');
                $table->string('award_position')->nullable();
                $table->text('award_description')->nullable();
                $table->string('certificate_path')->nullable();
                $table->string('award_photo_path')->nullable();
                $table->uuid('created_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('awards');
        Schema::dropIfExists('issued_certificates');
        Schema::dropIfExists('certificate_templates');
    }
};