<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompagniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compagnies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('logo')->nullable();
            $table->string('slogan')->nullable();
            $table->string('single')->nullable();
            $table->string('description')->nullable();
            $table->string('image')->nullable();
            $table->string('address')->nullable();
            $table->string('mobile')->nullable();
            $table->string('balance')->default(0);
            $table->integer('country_code')->default(0);
            $table->integer('city_id')->default(0);
            $table->tinyInteger('status')->default('1');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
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
        Schema::dropIfExists('compagnies');
    }
}
