<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->string('title', 255)->nullable();
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('subscriber_id', 255)->nullable();
            $table->string('user_login', 60)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('user_nicename', 50)->nullable();
            $table->string('email', 255)->unique()->nullable();
            $table->unsignedBigInteger('current_team_id')->nullable();
            $table->string('user_url', 100)->nullable();
            $table->datetime('user_registered')->nullable();
            $table->string('user_activation_key', 255)->nullable();
            $table->tinyInteger('user_status')->default(1);
            $table->string('display_name', 255)->nullable();
            $table->string('dob', 255)->nullable();
            $table->string('gender', 255)->nullable();
            $table->string('phone', 255)->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('profile_img')->nullable();
            $table->string('device_token', 255)->nullable();
            $table->longText('social_id')->nullable();
            $table->longText('social_temp_email')->nullable();
            $table->enum('signin_method', ['basic', 'google', 'facebook', 'apple']);
            $table->integer('language_id')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('hash_generate', 255)->nullable();
            $table->string('verify_token', 255)->nullable();
            $table->timestamp('reset_hash_expiry')->nullable();
            $table->tinyInteger('is_active_hash')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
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
