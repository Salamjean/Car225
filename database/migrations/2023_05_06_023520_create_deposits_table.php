<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('boocked_ticket_id')->nullable();
            $table->integer('method_code')->nullable();
            $table->integer('try')->default(0);
            $table->tinyInteger('status')->default('0');
            $table->tinyInteger('from_api')->default('0');
            $table->decimal('amount')->default(0.0);
            $table->decimal('charge')->default(0.0);
            $table->decimal('rate')->default(0.0);
            $table->decimal('final_amo')->default(0.0);
            $table->string('method_currency');
            $table->string('btc_amo')->nullable();
            $table->string('btc_wallet')->nullable();
            $table->string('trx')->nullable();
            $table->string('city')->nullable();
            $table->text('detail')->nullable();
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
        Schema::dropIfExists('deposits');
    }
}
