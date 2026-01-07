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
        Schema::create('lineups', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('category_id')->nullable();
            $table->string('name', 255);
            $table->string('en_name', 255)->nullable();
            $table->tinyInteger('is_send_alert')->default(0);
            $table->integer('max_month')->nullable();
            $table->integer('period_month')->nullable();
            $table->string('title', 255)->nullable();
            $table->string('text', 1000)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lineups');
    }
};
