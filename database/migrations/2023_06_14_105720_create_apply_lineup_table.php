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
        Schema::create('apply_lineup', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->index('apply_id');
            $table->integer('lineup_id')->index('lineup_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('done_date')->nullable();
            $table->enum('cronjob', ['open', 'close'])->nullable()->default('close');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_lineup');
    }
};
