<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompagnieNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compagnie_notifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->default(0);
            $table->integer('booked_ticket_id')->default(0);
            $table->tinyInteger('read_status')->default('0');
            $table->string('title')->nullable();
            $table->text('click_url')->nullable();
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
        Schema::dropIfExists('compagnie_notifications');
    }
}
