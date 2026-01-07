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
        Schema::create('notes', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable();
            $table->integer('user_id');
            $table->integer('visa_id');
            $table->string('title', 255)->nullable();
            $table->string('text', 2000)->nullable();
            $table->timestamp('date_written')->nullable();
            $table->enum('for', ['self', 'advisor'])->default('self');
            $table->integer('expert_id')->nullable();
            $table->unsignedTinyInteger('is_seen')->nullable()->default(0);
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
        Schema::dropIfExists('notes');
    }
};
