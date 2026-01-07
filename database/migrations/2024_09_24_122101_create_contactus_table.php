<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contactus', function (Blueprint $table) {
            $table->id(); // This will create an auto-incrementing primary key (id)
            $table->foreignId('apply_id')->nullable();
            $table->foreignId('user_id');
            $table->foreignId('visa_id')->nullable();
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
}
