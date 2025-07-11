<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_settings', function (Blueprint $table) {
            Schema::dropIfExists('system_settings');
            $table->uuid('setting_id')->primary();
            $table->foreignUuid('edited_by')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->string('control_number_deadline')->nullable();
            $table->text('invoice_other_information')->nullable();
            $table->timestamp('record_created_at')->useCurrent();
            $table->timestamp('record_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_settings');
    }
}
