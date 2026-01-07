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
        Schema::create('introduction_rewards', function (Blueprint $table) {
            $table->id()->unique('introduction_rewards_int_uindex');
            $table->unsignedInteger('wallet')->nullable()->default(0);
            $table->enum('wallet_unit', ['AUD', 'IRR'])->nullable()->default('IRR');
            $table->unsignedInteger('credit')->nullable()->default(0);
            $table->softDeletes();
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
        Schema::dropIfExists('introduction_rewards');
    }
};
