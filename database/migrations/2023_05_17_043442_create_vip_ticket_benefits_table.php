<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVipTicketBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vip_ticket_benefits', function (Blueprint $table) {
            Schema::dropIfExists('vip_ticket_benefits');
            $table->uuid('benefit_id')->primary();
            $table->string('package_id')->nullable();
            $table->foreign('package_id')->references('vip_package_id')->on('vip_ticket_packages')->onDelete('RESTRICT');
            $table->string('benefit_name');
            $table->text('benefit_descriptions')->nullable();
            $table->timestamp('benefit_created_at')->useCurrent();
            $table->timestamp('benefit_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vip_ticket_benefits');
    }
}
