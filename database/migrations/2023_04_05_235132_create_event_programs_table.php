<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventProgramsTable extends Migration
{
    /**
     * Run the migrations.'program_id','program_title','program_description','program_file','event','share_program'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_programs', function (Blueprint $table) {
            Schema::dropIfExists('event_programs');
            $table->uuid('program_id')->primary();
            $table->text('program_title');
            $table->text('program_description');
            $table->text('program_file')->nullable();
            $table->foreignUuid('event')->references('event_id')->on('events')->onDelete('RESTRICT');
            $table->integer('share_program')->default(0)->nullable();
            $table->string('program_date');
            $table->timestamp('program_created_at')->useCurrent();
            $table->timestamp('program_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_programs');
    }
}
