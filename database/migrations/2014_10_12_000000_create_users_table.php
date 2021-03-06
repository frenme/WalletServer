<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->double('percent')->default(0.4);
            $table->string('confirm_code')->nullable();
            $table->string('pin')->nullable();
            $table->integer('wallet_status')->default(1);
            $table->boolean('is_confirm_payment_email')->default(false);
            $table->boolean('is_2fa')->default(false);
            $table->boolean('is_notifications')->default(false);

            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();

            $table->string('google')->nullable();
            $table->string('facebook')->nullable();
            $table->string('telegram')->nullable();

            $table->boolean('is_ban')->default(false);

            $table->unsignedBigInteger('sign_in_time')->default(0);
            $table->boolean('is_active')->default(false);
            $table->boolean('is_dark_theme')->default(false);

            $table->unsignedBigInteger('refer1_id')->nullable();
            $table->unsignedBigInteger('refer2_id')->nullable();
            $table->unsignedBigInteger('refer3_id')->nullable();

            $table->string('secret_words')->nullable();
            $table->string('fb_token')->nullable();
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
}
