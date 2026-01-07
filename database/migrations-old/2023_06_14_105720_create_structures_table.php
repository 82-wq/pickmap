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
        Schema::create('structures', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('group_id');
            $table->integer('parent_id')->default(0);
            $table->integer('mission_id');
            $table->integer('form_id')->nullable();
            $table->integer('position')->nullable();
            $table->enum('for', ['admin', 'client']);
            $table->integer('expert_id')->nullable();
            $table->boolean('automatic_confirmation')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('structures');
    }
};
