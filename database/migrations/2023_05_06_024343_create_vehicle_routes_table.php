<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehicleRoutesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_routes', function (Blueprint $table) {
            $table->id();
            $table->integer('compagnie_id');
            $table->integer('start_from')->default(0);
            $table->integer('end_to')->default(0);
            $table->tinyInteger('status')->default('1');
            $table->string('name')->nullable();
            $table->string('distance')->nullable();
            $table->string('time')->nullable();
            $table->text('stoppages')->nullable();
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
        Schema::dropIfExists('vehicle_routes');
    }
}
