<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('participant_suspensions')) {
            Schema::create('participant_suspensions', function (Blueprint $table) {
                $table->uuid('suspension_id')->primary();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('exhibition_year')->nullable();
                $table->string('reason')->nullable();
                $table->text('description')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status')->default('ACTIVE'); // ACTIVE, PENDING_REVIEW, CLEARED, REJECTED
                $table->uuid('suspended_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('suspension_documents')) {
            Schema::create('suspension_documents', function (Blueprint $table) {
                $table->uuid('document_id')->primary();
                $table->uuid('suspension_id')->index();
                $table->string('document_type')->nullable();
                $table->string('document_name');
                $table->string('document_path');
                $table->string('document_mime')->nullable();
                $table->integer('document_size')->nullable();
                $table->text('notes')->nullable();
                $table->uuid('uploaded_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('participant_suspensions');
        Schema::dropIfExists('suspension_documents');
    }
};