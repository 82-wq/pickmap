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
        Schema::create('rewardable_visas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('introduction_reward_id')->default(0);
            $table->unsignedInteger('rewarded_visas_id')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rewardable_visas');
    }
};
