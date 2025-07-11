<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *'','','','',''
     * @return void
     */
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->uuid('commentId')->primary();
            $table->foreignUuid('commentedBy')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->longText('comment');
            $table->string('referenceId')->nullable();
            $table->string('commentStatus')->nullable();
            $table->timestamp('commentDate')->useCurrent();
            $table->timestamp('commentUpdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comments');
    }
}
