<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('companies')) {
            return;
        }

        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'country')) {
                $table->string('country')->nullable();
            }
            if (!Schema::hasColumn('companies', 'council')) {
                $table->string('council')->nullable();
            }
            if (!Schema::hasColumn('companies', 'institution_type')) {
                $table->string('institution_type')->nullable()->default('PRIVATE');
            }
        });
    }

    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['country', 'council', 'institution_type']);
        });
    }
};