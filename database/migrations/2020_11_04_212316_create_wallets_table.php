<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            $table->double('btc_bal')->nullable()->default(0.0);
            $table->double('eth_bal')->nullable()->default(0.0);
            $table->double('ltc_bal')->nullable()->default(0.0);
            $table->double('doge_bal')->nullable()->default(0.0);

            $table->unsignedBigInteger('btc_time')->nullable()->default(0);
            $table->unsignedBigInteger('eth_time')->nullable()->default(0);
            $table->unsignedBigInteger('ltc_time')->nullable()->default(0);
            $table->unsignedBigInteger('doge_time')->nullable()->default(0);

            $table->unsignedBigInteger('btc_first_add')->nullable()->default(0);
            $table->unsignedBigInteger('eth_first_add')->nullable()->default(0);
            $table->unsignedBigInteger('ltc_first_add')->nullable()->default(0);
            $table->unsignedBigInteger('doge_first_add')->nullable()->default(0);

            $table->string('btc_wallet')->nullable();
            $table->string('eth_wallet')->nullable();
            $table->string('ltc_wallet')->nullable();
            $table->string('doge_wallet')->nullable();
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
        Schema::dropIfExists('wallets');
    }
}
