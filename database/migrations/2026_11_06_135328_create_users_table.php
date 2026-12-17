<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->uuid('user_uuid')->nullable();
                $table->string('email')->unique();
                $table->string('phone_number')->nullable();
                $table->string('role')->nullable();
                $table->string('profile_image')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('api_token', 80)->nullable()->unique();
                $table->string('remember_token', 100)->nullable();
                $table->timestamp('user_created_at')->useCurrent();
                $table->timestamp('updated_at')->nullable();
                $table->string('user_ip_address')->nullable();
                $table->string('user_signature')->nullable();
                $table->string('user_status')->default('1');
                $table->string('first_name');
                $table->string('middle_name')->nullable();
                $table->string('last_name');
                $table->string('account_status')->default('1');
                $table->string('account_type')->default('2');
                $table->integer('password_updated')->default(0);
                $table->integer('profile_updated')->default(0);
                $table->string('myCompany')->nullable();
                $table->integer('isAcceptedTerms')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};