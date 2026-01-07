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
        Schema::create('repeat_user_alert', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_alert_id')->nullable();
            $table->integer('number')->nullable();
            $table->enum('date_type', ['day', 'week', 'month', 'year'])->nullable()->default('day');
            $table->enum('action_type', ['before', 'after'])->nullable()->default('before');
            $table->string('title', 250)->nullable();
            $table->text('text')->nullable();
            $table->string('en_title', 250)->nullable();
            $table->text('en_text')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('repeat_user_alert');
    }
};
