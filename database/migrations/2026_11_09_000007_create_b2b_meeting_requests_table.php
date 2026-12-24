<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('b2b_meeting_requests')) {
            return;
        }

        Schema::create('b2b_meeting_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('requester_company_id');
            $table->string('target_company_id');
            $table->string('event_id')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('PENDING'); // PENDING, ACCEPTED, DECLINED
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('b2b_meeting_requests');
    }
};