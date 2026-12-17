<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('discount_documents')) {
            Schema::create('discount_documents', function (Blueprint $table) {
                $table->uuid('document_id')->primary();
                $table->uuid('discount_request_id')->index();
                $table->string('document_type')->nullable();
                $table->string('document_name');
                $table->string('document_path');
                $table->string('document_mime')->nullable();
                $table->integer('document_size')->nullable();
                $table->uuid('uploaded_by')->nullable()->index();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('discount_documents');
    }
};