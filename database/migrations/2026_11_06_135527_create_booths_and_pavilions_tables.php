<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('booths')) {
            Schema::create('booths', function (Blueprint $table) {
                $table->string('boothID')->primary();
                $table->string('pavilionID')->nullable()->index();
                $table->string('boothNumber')->nullable();
                $table->string('boothCategory')->nullable();
                $table->string('boothSize')->nullable();
                $table->string('boothType')->nullable();
                $table->decimal('boothPrice', 15, 2)->default(0);
                $table->string('boothStatus')->default('AVAILABLE');
                $table->string('exhibition_year')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('pavilions')) {
            Schema::create('pavilions', function (Blueprint $table) {
                $table->string('pavilionID')->primary();
                $table->string('pavilionName');
                $table->string('pavilionLocation')->nullable();
                $table->string('pavilionType')->nullable();
                $table->string('pavilionStatus')->default('AVAILABLE');
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('booths');
        Schema::dropIfExists('pavilions');
    }
};