<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_militaries', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('user_id')->nullable();
            $table->enum('status', ['dont_have', 'finished', 'medical', 'non-medical'])->nullable();
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->dateTime('from_date')->nullable();
            $table->dateTime('to_date')->nullable();
            $table->string('description', 500)->nullable();
            $table->foreignId('training_country_id')->nullable();
            $table->foreignId('training_state_id')->nullable();
            $table->foreignId('training_city_id')->nullable();
            $table->dateTime('training_from_date')->nullable();
            $table->dateTime('training_to_date')->nullable();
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
        Schema::dropIfExists('user_militaries');
    }
};
