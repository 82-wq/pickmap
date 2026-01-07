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
        Schema::create('contactus', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable();
            $table->integer('user_id');
            $table->integer('visa_id')->nullable();
            $table->enum('contact_with', ['lawyer', 'consultant', 'finance'])->nullable();
            $table->string('context', 500)->nullable();
            $table->integer('expert_id')->nullable();
            $table->string('contact_result', 500)->nullable();
            $table->string('message', 1000)->nullable();
            $table->enum('status', ['New', 'Answered'])->default('New');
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
        Schema::dropIfExists('contactus');
    }
};
