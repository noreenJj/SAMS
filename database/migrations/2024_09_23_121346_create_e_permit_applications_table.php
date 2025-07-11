<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEPermitApplicationsTable extends Migration
{
    /**
     * Run the migrations.'','companyId','appliedBy'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('e_permit_applications', function (Blueprint $table) {
            Schema::dropIfExists('e_permit_applications');
            $table->uuid('applicationId')->primary();
            $table->foreignUuid('companyId')->references('companyID')->on('companies')->onDelete('RESTRICT');
            $table->foreignUuid('appliedBy')->references('user_uuid')->on('users')->onDelete('RESTRICT');
            $table->integer('applicationStatus')->default(1);
            $table->longText('applicationComment')->nullable();
            $table->foreignUuid('typeOfPromotionEvent')->references('eventTypeId')->on('promotion_event_types')->onDelete('RESTRICT');
            $table->timestamp('applicationDate')->useCurrent();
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
        Schema::dropIfExists('e_permit_applications');
    }
}
