<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedBacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('feed_backs', function (Blueprint $table) {
            $table->uuid('feedback_id')->primary();
            $table->foreignUuid('asked_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('attended_by')->nullable();
            $table->foreign('attended_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->text('customer_comment');
            $table->text('answer')->nullable();
            $table->integer('is_faq')->default(0);
            $table->timestamp('asked_at')->useCurrent();
            $table->timestamp('attended_on')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('feed_backs');
    }
}
