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
        Schema::create('calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_id')->nullable();
            $table->foreignId('user_id');
            $table->foreignId('visa_id');
            $table->timestamp('date')->nullable();
            $table->enum('contact_with', ['user', 'accountant', 'AssistTalk'])->default('user');
            $table->string('contact_result', 500)->nullable();
            $table->string('message', 500)->nullable();
            $table->foreignId('expert_id')->nullable();;
            $table->boolean('is_call')->default(false);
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
        Schema::dropIfExists('calls');
    }
};
