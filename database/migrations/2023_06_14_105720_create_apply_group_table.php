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
        Schema::create('apply_group', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id');
            $table->integer('group_id');
            $table->enum('status', ['open', 'close'])->default('open');
            $table->string('reject_note', 1000)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_group');
    }
};
