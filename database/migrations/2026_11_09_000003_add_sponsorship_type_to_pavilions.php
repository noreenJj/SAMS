<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('pavilions')) {
            return;
        }

        if (!Schema::hasColumn('pavilions', 'sponsorship_type')) {
            Schema::table('pavilions', function (Blueprint $table) {
                $table->string('sponsorship_type')->default('NORMAL');
                // Values: NORMAL, SPONSORED
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('pavilions', 'sponsorship_type')) {
            Schema::table('pavilions', function (Blueprint $table) {
                $table->dropColumn('sponsorship_type');
            });
        }
    }
};