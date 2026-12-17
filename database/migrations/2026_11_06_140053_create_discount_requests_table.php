<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('discount_requests')) {
            Schema::create('discount_requests', function (Blueprint $table) {
                $table->uuid('discount_request_id')->primary();
                $table->string('companyID')->nullable()->index();
                $table->string('userID')->nullable()->index();
                $table->string('exhibition_year')->nullable();
                $table->string('discount_type')->nullable();
                $table->decimal('requested_amount', 15, 2)->default(0);
                $table->decimal('approved_amount', 15, 2)->default(0);
                $table->string('status')->default('PENDING'); // PENDING, APPROVED, REJECTED
                $table->text('reason')->nullable();
                $table->text('admin_comment')->nullable();
                $table->uuid('approved_by')->nullable()->index();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('discount_requests');
    }
};