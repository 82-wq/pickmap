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
        Schema::create('user_step', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable();
            $table->integer('user_id');
            $table->integer('visa_id');
            $table->integer('step_id');
            $table->integer('expert_id')->nullable();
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
        Schema::dropIfExists('user_step');
    }
};
