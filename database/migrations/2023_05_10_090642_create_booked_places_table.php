<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookedPlacesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booked_places', function (Blueprint $table) {
            $table->id();
            $table->integer('trip_id');
            $table->integer('compagnie_id');
            $table->integer('nb_remaining');
            $table->integer('nb_seat');
            $table->date('date_of_journey');
            $table->time('hour_start_of_journey');
            $table->time('hour_end_of_journey');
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
        Schema::dropIfExists('booked_places');
    }
}
