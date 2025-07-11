<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationReviewersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_reviewers', function (Blueprint $table) {
            $this->down();
            $table->uuid('mappingId')->primary();
            $table->foreignUuid('applicationReference')->references('applicationId')->on('e_permit_applications')->onDelete('RESTRICT');
            $table->foreignUuid('asignedUser')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->timestamp('mappingDate')->useCurrent();
            $table->timestamp('updatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('application_reviewers');
    }
}
