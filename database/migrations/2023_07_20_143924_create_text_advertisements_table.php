<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTextAdvertisementsTable extends Migration
{
    /**
     * Run the migrations. 'advertisement_id','advertisement_title','advertisement_link','advertising_days','status'
     *
     * @return void
     */
    public function up()
    {
        Schema::create('text_advertisements', function (Blueprint $table) {
            $table->uuid('advertisement_id')->primary();
            $table->text('advertisement_title');
            $table->string('advertisement_link')->nullable();
            $table->integer('advertising_days')->default(0);
            $table->integer('status')->default(0);
            $table->timestamp('advert_date')->useCurrent();
            $table->timestamp('advert_updated_at')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('text_advertisements');
    }
}
