<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('space_categories', 'categoryType')) {
            Schema::table('space_categories', function (Blueprint $table) {
                $table->string('categoryType', 20)->default('Joint')->after('category_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('space_categories', 'categoryType')) {
            Schema::table('space_categories', function (Blueprint $table) {
                $table->dropColumn('categoryType');
            });
        }
    }
};
