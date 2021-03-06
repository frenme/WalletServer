<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->double('amount')->default(0.0);
            $table->double('amount_usd')->default(0.0);
            $table->unsignedBigInteger('time');
            $table->integer('type');
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->integer('currency')->nullable();
            $table->string('payment_code')->nullable();
            $table->double('fee')->nullable();
            $table->unsignedBigInteger('other_id')->nullable();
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
        Schema::dropIfExists('transactions');
    }
}
