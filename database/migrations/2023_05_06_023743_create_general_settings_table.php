<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGeneralSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('sitename')->nullable();
            $table->string('cur_text')->nullable();
            $table->string('cur_sym')->nullable();
            $table->string('email_from')->nullable();
            $table->string('sms_api')->nullable();
            $table->string('base_color')->nullable();
            $table->string('active_template')->nullable();
            $table->text('email_template')->nullable();
            $table->text('mail_config')->nullable();
            $table->text('sms_config')->nullable();
            $table->text('sys_version')->nullable();
            $table->tinyInteger('en')->default('0');
            $table->tinyInteger('ev')->default('0');
            $table->tinyInteger('sv')->default('0');
            $table->tinyInteger('sn')->default('0');
            $table->tinyInteger('force_ssl')->default('0');
            $table->tinyInteger('secure_password')->default('0');
            $table->tinyInteger('agree')->default('0');
            $table->tinyInteger('registration ')->default('0');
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
        Schema::dropIfExists('general_settings');
    }
}
