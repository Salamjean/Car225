<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('username')->unique();
            $table->string('birth_date');
            $table->string('email')->unique();
            $table->string('country_code')->nullable();
            $table->string('person_sos')->nullable();
            $table->string('mobile_person_sos')->nullable();
            $table->string('mobile')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->text('address')->nullable();
            $table->tinyInteger('status')->default('1');
            $table->tinyInteger('ev')->default('0');
            $table->tinyInteger('sv')->default('0');
            $table->string('ver_code')->nullable();
            $table->dateTime('ver_code_send_at')->nullable();
            $table->string('tsc')->nullable();

            $table->integer('point')->default(0);
            $table->integer('total_point')->default(0);

            $table->string('sponsorship')->unique()->nullable();
            $table->integer('sponsorship_id')->nullable();
            $table->string('sponsorship_verif')->nullable();

            $table->rememberToken();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
