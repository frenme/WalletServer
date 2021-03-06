<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIdentificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('identifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->boolean('is_approve')->nullable();
            $table->integer('old_status');
            $table->integer('new_status');

            //for status REVIEWED
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('birth_date')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('passport_issue_date')->nullable();

            //for status IDENTIFIED
            $table->string('first_passport_photo')->nullable();
            $table->string('second_passport_photo')->nullable();
            $table->string('selfie_with_dashboard_photo')->nullable();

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
        Schema::dropIfExists('identifications');
    }
}
