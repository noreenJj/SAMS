<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreatedEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
    {
        Schema::create('created_emails', function (Blueprint $table) {
            Schema::dropIfExists('created_emails'); // this line is added to drop the table if it exists
            $table->uuid('emailId')->primary(); // this line is added to create a primary key
            $table->string('createdBy'); 
            $table->string('emailTo');
            $table->string('copyTo')->nullable();
            $table->string('linkLable')->nullable();
            $table->string('receiverName');
            $table->string('regardsName');
            $table->string('emailSubject');
            $table->string('emailLink')->nullable();
            $table->longText('emailContent')->nullable();
            $table->string('emailStatus')->comment('SENT, PENDING, FAILED');
            $table->string('scheduledAt');
            $table->timestamp('emailDate')->useCurrent();
            $table->timestamp('emailUpdatedAt')->useCurrentOnUpdate()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('created_emails');
    }
}
