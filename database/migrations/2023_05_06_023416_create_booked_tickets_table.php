<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_tickets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('passenger_id')->nullable();
            $table->integer('reference');
            $table->integer('compagnie_id')->default(0);
            $table->bigInteger('trip_id')->default(0);
            $table->integer('gender')->default(0);
            $table->string('source_destination')->nullable();
            $table->integer('pickup_point')->default(0);
            $table->integer('dropping_point')->default(0);
            $table->string('seats')->nullable();
            $table->integer('ticket_count')->default(0);
            $table->decimal('unit_price')->default(0.0);
            $table->decimal('sub_price')->default(0.0);
            $table->date('date_of_journey')->nullable();
            $table->string('pnr_number')->nullable();
            $table->tinyInteger('status')->default('1');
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
        Schema::dropIfExists('booked_tickets');
    }
}
