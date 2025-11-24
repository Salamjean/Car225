<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVerificationPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('verification_payments', function (Blueprint $table) {
            $table->id();
            $table->string('wave_id')->unique();
            $table->integer('trips_id');
            $table->integer('amount');
            $table->integer('seats');
            $table->enum('status', ['pending', 'success'])->default('pending');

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
        Schema::dropIfExists('verification_payments');
    }
}
