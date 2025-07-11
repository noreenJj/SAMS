<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventSponsorsTable extends Migration
{
    /**
     * Run the migrations. 'sponsor_id','sponsor_name','sponsor_logo','sponsor_website'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_sponsors', function (Blueprint $table) {
            $table->uuid('sponsor_id')->primary();
            $table->string('sponsor_name');
            $table->string('sponsor_logo');
            $table->string('sponsor_website')->nullable();
            $table->timestamp('event_sponsor_created_at')->useCurrent();
            $table->timestamp('event_sponsor_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_sponsors');
    }
}
