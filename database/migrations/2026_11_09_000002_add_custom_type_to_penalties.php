<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->string('custom_type')->nullable()->after('penalty_type');
        });
    }

    public function down()
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->dropColumn('custom_type');
        });
    }
};