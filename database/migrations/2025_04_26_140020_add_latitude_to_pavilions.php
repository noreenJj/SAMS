<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLatitudeToPavilions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pavilions', function (Blueprint $table) {
            $table->float('latitude', 10, 8)->nullable();
            $table->float('longitude', 11, 8)->nullable()->after('latitude');
            $table->string('location')->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pavilions', function (Blueprint $table) {
            //
        });
    }
}
