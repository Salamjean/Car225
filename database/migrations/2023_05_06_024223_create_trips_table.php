<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->integer('compagnie_id');
            $table->integer('fleet_type_id')->default(0);
            $table->integer('vehicle_route_id')->default(0);
            $table->integer('reserved_seat')->default(0);
            $table->integer('schedule_id')->default(0);
            $table->integer('start_from')->default(0);
            $table->integer('end_to')->default(0);

            $table->integer('station_start_from')->nullable();
            $table->integer('station_end_to')->nullable();

            $table->tinyInteger('status')->default('1');
            $table->string('title')->nullable();
            $table->string('day_off')->nullable();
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
        Schema::dropIfExists('trips');
    }
}
