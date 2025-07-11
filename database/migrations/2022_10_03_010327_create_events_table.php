<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            Schema::dropIfExists('events');
            $table->uuid('event_id')->primary();
            $table->string('event_name');
            $table->longText('event_descriptions')->nullable();
            $table->string('event_profile_image')->nullable();
            $table->string('event_status')->default(0);
            $table->string('event_location');
            $table->date('event_start_date');
            $table->date('event_end_date');
            $table->timestamp('event_created_at')->useCurrent();
            $table->timestamp('event_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
    }
}
