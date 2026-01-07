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
        Schema::create('action_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('tags')->nullable();
            $table->unsignedBigInteger('apply_id')->nullable();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->text('description')->nullable();
            $table->enum('priority', ['low', 'high', 'medium'])->nullable()->default('low');
            $table->dateTime('deadline_date')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->unsignedBigInteger('completer_id')->nullable();
            $table->unsignedBigInteger('creator_id')->nullable();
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
        Schema::dropIfExists('action_plans');
    }
};
