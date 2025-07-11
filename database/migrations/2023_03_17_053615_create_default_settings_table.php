<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDefaultSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('default_settings', function (Blueprint $table) {
            Schema::dropIfExists('default_settings');
            $table->uuid('default_setting_id')->primary();
            $table->foreignUuid('setting_created_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->integer('notification_channel')->default(1);
            $table->string('invoice_deadline_date')->nullable();
            $table->text('invoice_other_information')->nullable();
            $table->text('system_title')->nullable();
            $table->string('system_version')->nullable();
            $table->timestamp('setting_created_at')->useCurrent();
            $table->timestamp('setting_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('default_settings');
    }
}
